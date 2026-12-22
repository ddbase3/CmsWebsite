<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Auth;

use Base3\CoreFoundation\Accesscontrol\Api\IAccesscontrol;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationAdministrationService;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationService;
use Base3\CoreFoundation\Authorization\Dto\AuthorizationCapabilities;
use Base3\CoreFoundation\Authorization\Dto\AuthorizationDecision;
use Base3\CoreFoundation\Authorization\Dto\AuthorizationGrant;
use Base3\CoreFoundation\Authorization\Dto\AuthorizationRequest;
use Base3\CoreFoundation\Authorization\Dto\AuthorizationSubject;
use Base3\CoreFoundation\Authorization\Dto\ResourceReference;
use Base3\CoreFoundation\Authorization\Dto\SubjectReference;
use Base3\CoreFoundation\Configuration\Api\IConfiguration;
use Base3\CoreFoundation\Usermanager\Permission;
use Base3\ContentManagement\Api\IContentRepository;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/** Project authority for one explicitly configured SingleAuth editor and public CMS pages. */
final class SingleCmsAuthority implements IAuthorizationService, IAuthorizationAdministrationService {

	private const AUTHORITY = 'cmswebsite';
	private const PUBLIC_SUBJECT = 'public';

	public function __construct(
		private readonly IAccesscontrol $accesscontrol,
		private readonly IConfiguration $configuration,
		private readonly IContentRepository $pages
	) {}

	/** @return string Exact authority of this standalone website. */
	public function getDefaultAuthority(): string {
		return self::AUTHORITY;
	}

	/** @return AuthorizationDecision Decision from the configured single-user authority and page visibility. */
	public function decide(AuthorizationRequest $request): AuthorizationDecision {
		return $this->decideMany(['request' => $request])['request'];
	}

	/**
	 * Resolves independent requests without a second permission store. Anonymous viewing
	 * requires an explicitly public, enabled CMS page. All writes require SingleAuth.
	 * @param array<int|string,AuthorizationRequest> $requests Requested decisions
	 * @return array<int|string,AuthorizationDecision> One decision for every input key
	 * @throws InvalidArgumentException For non-request inputs
	 */
	public function decideMany(array $requests): array {
		foreach ($requests as $request) {
			if (!$request instanceof AuthorizationRequest) throw new InvalidArgumentException('Expected AuthorizationRequest.');
		}
		if ($requests === []) return [];
		$owner = $this->isOwner();
		$decisions = [];
		$pending = [];
		foreach ($requests as $key => $request) {
			if ($request->authority !== self::AUTHORITY) {
				$decisions[$key] = AuthorizationDecision::indeterminate('unknown_authority');
				continue;
			}
			if ($request->subject !== null || $request->onBehalfOf !== null) {
				$decisions[$key] = AuthorizationDecision::deny('unsupported_principal');
				continue;
			}
			$permission = $request->permission;
			if ($request->resource === null) {
				$allowed = $permission->scope === 'cms.page' && in_array($permission->permission, ['create', 'manage'], true);
				$decisions[$key] = $allowed && $owner
					? AuthorizationDecision::allow('configured_editor') : AuthorizationDecision::deny('no_permission');
				continue;
			}
			$resource = $request->resource;
			if ($resource->type !== 'cms.page' || !is_int($resource->id) || $resource->id < 1
				|| $permission->scope !== 'cms.page' || !in_array($permission->permission, ['view', 'edit', 'manage', 'delete'], true)) {
				$decisions[$key] = AuthorizationDecision::deny('unsupported_resource');
				continue;
			}
			if ($owner) {
				$decisions[$key] = AuthorizationDecision::allow('configured_editor');
				continue;
			}
			if ($permission->permission !== 'view') {
				$decisions[$key] = AuthorizationDecision::deny('no_permission');
				continue;
			}
			$pending[$key] = $resource->id;
		}
		if ($pending !== []) {
			try {
				$flags = $this->pages->pageAccessFlags(array_values($pending));
				foreach ($pending as $key => $id) {
					$public = ($flags[$id]['public'] ?? false) && ($flags[$id]['enabled'] ?? false);
					$decisions[$key] = $public
						? AuthorizationDecision::allow('public_page') : AuthorizationDecision::deny('not_public');
				}
			} catch (Throwable) {
				foreach ($pending as $key => $_) $decisions[$key] = AuthorizationDecision::indeterminate('page_visibility_unavailable');
			}
		}
		$ordered = [];
		foreach ($requests as $key => $_) $ordered[$key] = $decisions[$key];
		return $ordered;
	}

	/**
	 * Describes only the fixed public-view subject supported by this project's authority.
	 * @param string $authority Exact authority identifier
	 * @param ResourceReference|null $resource Optional CMS page resource
	 * @return AuthorizationCapabilities Native project capabilities for the current actor
	 * @throws InvalidArgumentException On unknown authority or resource
	 */
	public function describe(string $authority, ?ResourceReference $resource = null): AuthorizationCapabilities {
		$this->assertAuthority($authority);
		if ($resource !== null) $this->pageId($resource);
		$owner = $this->isOwner();
		return new AuthorizationCapabilities($authority, $owner, $owner, false, ['role'], ['public_view_only']);
	}

	/**
	 * Exposes the only editable project permission, anonymous view of one page.
	 * @param string $authority Exact authority identifier
	 * @param ResourceReference|null $resource Optional CMS page resource
	 * @return list<Permission> Supported resource permission definitions
	 * @throws RuntimeException Unless the configured editor is authenticated
	 * @throws InvalidArgumentException For unsupported authority or resource
	 */
	public function getPermissions(string $authority, ?ResourceReference $resource = null): array {
		$this->assertAuthority($authority);
		if ($resource !== null) $this->pageId($resource);
		$this->requireOwner();
		return $resource === null ? [] : [Permission::for('cms.page', 'view')];
	}

	/**
	 * The 'public' audience is fixed and has no role table or user directory.
	 * @param ResourceReference $resource Native CMS page reference
	 * @return list<AuthorizationSubject> One editable public-view audience
	 * @throws RuntimeException Unless the configured editor is authenticated
	 * @throws InvalidArgumentException For unsupported resources
	 */
	public function getSubjects(ResourceReference $resource): array {
		$this->pageId($resource);
		$this->requireOwner();
		return [new AuthorizationSubject(
			new SubjectReference(self::AUTHORITY, 'role', self::PUBLIC_SUBJECT),
			self::PUBLIC_SUBJECT,
			true,
			['public' => true]
		)];
	}

	/**
	 * Reads the direct public-view flag from the CMS page itself.
	 * @param ResourceReference $resource Native CMS page reference
	 * @return list<AuthorizationGrant> Zero or one native public-view grant
	 * @throws RuntimeException Unless the configured editor is authenticated
	 * @throws InvalidArgumentException For unsupported or missing pages
	 */
	public function getGrants(ResourceReference $resource): array {
		$id = $this->pageId($resource);
		$this->requireOwner();
		$flags = $this->pages->pageAccessFlags([$id]);
		if (!isset($flags[$id])) throw new InvalidArgumentException('Unknown CMS page.');
		if (!$flags[$id]['public']) return [];
		return [new AuthorizationGrant(
			new SubjectReference(self::AUTHORITY, 'role', self::PUBLIC_SUBJECT),
			Permission::for('cms.page', 'view'),
			$resource,
			true,
			false
		)];
	}

	/**
	 * Replaces only the direct public-view grant, never identity or admin rights.
	 * @param ResourceReference $resource Native CMS page reference
	 * @param SubjectReference $subject Fixed public-view audience
	 * @param list<Permission> $permissions Empty to revoke or exactly one cms.page/view grant
	 * @return void
	 * @throws RuntimeException Unless the configured editor is authenticated
	 * @throws InvalidArgumentException For unsupported resource, subject or permissions
	 * @sideeffect Updates only the CMS-owned is_public flag via IContentRepository
	 */
	public function replaceGrants(ResourceReference $resource, SubjectReference $subject, array $permissions): void {
		$id = $this->pageId($resource);
		$this->requireOwner();
		if ($subject->authority !== self::AUTHORITY || $subject->kind !== 'role' || $subject->id !== self::PUBLIC_SUBJECT) {
			throw new InvalidArgumentException('Unsupported CMS grant subject.');
		}
		if (count($permissions) > 1) throw new InvalidArgumentException('Only public view can be granted.');
		foreach ($permissions as $permission) {
			if (!$permission instanceof Permission || $permission->scope !== 'cms.page' || $permission->permission !== 'view') {
				throw new InvalidArgumentException('Only public view can be granted.');
			}
		}
		$this->pages->setPagePublic($id, $permissions !== []);
	}

	/** @return bool Whether the authenticated identity exactly matches the configured editor. */
	private function isOwner(): bool {
		$single = $this->configuration->get('singleauth');
		if (!is_array($single)) return false;
		$user = $single['user'] ?? null;
		$hash = $single['pass'] ?? null;
		if (!is_string($user) || $user === '' || strtolower($user) === 'internal') return false;
		if (!is_string($hash) || preg_match('/^[a-f0-9]{40}$/i', $hash) !== 1) return false;
		try {
			$actor = $this->accesscontrol->getUserId();
		} catch (Throwable) {
			return false;
		}
		return is_string($actor) && hash_equals($user, $actor);
	}

	/** @return void */
	private function requireOwner(): void {
		if (!$this->isOwner()) throw new RuntimeException('CMS rights administration requires the configured editor.');
	}

	/** @param string $authority Project authority @return void @throws InvalidArgumentException */
	private function assertAuthority(string $authority): void {
		if ($authority !== self::AUTHORITY) throw new InvalidArgumentException('Unknown CMS authority.');
	}

	/** @param ResourceReference $resource Exact resource @return int ID @throws InvalidArgumentException */
	private function pageId(ResourceReference $resource): int {
		$this->assertAuthority($resource->authority);
		if ($resource->type !== 'cms.page' || !is_int($resource->id) || $resource->id < 1) {
			throw new InvalidArgumentException('Unknown CMS page resource.');
		}
		return $resource->id;
	}
}
