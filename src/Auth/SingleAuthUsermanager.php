<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Auth;

use Base3\CoreFoundation\Accesscontrol\Api\IAccesscontrol;
use Base3\CoreFoundation\Configuration\Api\IConfiguration;
use Base3\Core\Usermanager\No\NoUsermanager;
use Base3\CoreFoundation\Usermanager\User;

/** Exposes only the configured SingleAuth identity; does not infer permissions or roles. */
final class SingleAuthUsermanager extends NoUsermanager {

	public function __construct(
		private readonly IAccesscontrol $accesscontrol,
		private readonly IConfiguration $configuration
	) {}

	public function getUser(): ?User {
		$single = $this->configuration->get('singleauth');
		if (!is_array($single)) return null;
		$login = $single['user'] ?? null;
		$hash = $single['pass'] ?? null;
		if (!is_string($login) || $login === '' || strtolower($login) === 'internal') return null;
		if (!is_string($hash) || preg_match('/^[a-f0-9]{40}$/i', $hash) !== 1) return null;
		$actor = $this->accesscontrol->getUserId();
		if (!is_string($actor) || !hash_equals($login, $actor)) return null;
		return User::fromArray(['id' => $login, 'userid' => $login, 'name' => $login]);
	}

	public function getUserById(int|string $id): ?User {
		$user = $this->getUser();
		return $user !== null && (string)$id === $user->id ? $user : null;
	}
}
