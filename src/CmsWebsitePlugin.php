<?php declare(strict_types=1);

namespace Base3\CmsWebsite;

use Base3\CoreFoundation\Accesscontrol\Api\IAccesscontrol;
use Base3\Core\Accesscontrol\Authentication\SingleAuth;
use Base3\Core\Accesscontrol\Authentication\SessionAuth;
use Base3\Core\Accesscontrol\Selected\SelectedAccesscontrol;
use Base3\CoreFoundation\Api\IAssetResolver;
use Base3\CoreFoundation\Api\IContainer;
use Base3\CoreFoundation\Api\IPlugin;
use Base3\CoreFoundation\Api\IClassMap;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationAdministrationService;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationService;
use Base3\CmsWebsite\Auth\SingleCmsAuthority;
use Base3\CoreFoundation\Database\Api\IDatabase;
use Base3\Core\Database\Mysql\MysqlDatabase;
use Base3\CoreFoundation\Migration\Api\IMigrationRunner;
use Base3\Core\Migration\Database\DatabaseMigrationRunner;
use Base3\Core\Middleware\Accesscontrol\AccesscontrolMiddleware;
use Base3\Core\Middleware\Session\SessionMiddleware;
use Base3\CoreFoundation\Usermanager\Api\IUsermanager;
use Base3\CmsWebsite\Auth\SingleAuthUsermanager;
use Base3\ContentManagement\Route\ContentManagementRoute;
use Base3\CoreFoundation\Configuration\Api\IConfiguration;
use Base3\Core\BaseAssetResolver;
use Base3\CoreFoundation\Language\Api\ILanguage;
use Base3\Core\Language\MultiLang\MultiLang;
use Base3\CoreFoundation\Session\Api\ISession;
use Base3\Core\Session\PhpSession\PhpSession;
use Base3\Core\Route\Cli\CliRoute;
use Base3\Core\Route\QueryLegacy\QueryLegacyRoute;
use Base3\CoreFoundation\ServiceSelector\Api\IServiceSelector;
use Base3\Core\ServiceSelector\Routing\RoutingServiceSelector;
use Base3\Base3Tools\Status\Api\IStatusHandler;
use Base3\Base3Tools\Status\File\FileStatusHandler;

/** Standalone CMS project composition with configuration-backed BASE3 identity, CMS authority and CMS routing. */
final class CmsWebsitePlugin implements IPlugin {

	public function __construct(private readonly IContainer $container) {}

	public static function getName(): string {
		return 'cmswebsiteplugin';
	}

	public function init(): void {
		$this->container
			->set(self::getName(), $this, IContainer::SHARED)
			->set(ISession::class, fn() => new PhpSession(), IContainer::SHARED | IContainer::NOOVERWRITE)
			->set('session', ISession::class, IContainer::ALIAS)
			->set('language', fn($c) => new MultiLang($c->get(IConfiguration::class), $c->get(ISession::class)), IContainer::SHARED)
			->set(ILanguage::class, 'language', IContainer::ALIAS)
			->set('statushandler', fn($c) => new FileStatusHandler($c->get(IAccesscontrol::class)), IContainer::SHARED)
			->set(IStatusHandler::class, 'statushandler', IContainer::ALIAS)
			->set(IAssetResolver::class, fn() => new BaseAssetResolver(), IContainer::SHARED)
			->set(IDatabase::class, fn($c) => new MysqlDatabase($c->get(IConfiguration::class)), IContainer::SHARED | IContainer::NOOVERWRITE)
			->set('database', IDatabase::class, IContainer::ALIAS)
			->set('accesscontrol', fn($c) => new SelectedAccesscontrol([
				fn() => new SessionAuth($c->get(ISession::class)),
				fn() => new SingleAuth()
			]), IContainer::SHARED)
			->set(IAccesscontrol::class, 'accesscontrol', IContainer::ALIAS)
			->set(IUsermanager::class, fn($c) => new SingleAuthUsermanager($c->get(IAccesscontrol::class), $c->get(IConfiguration::class)), IContainer::SHARED)
			->set('usermanager', IUsermanager::class, IContainer::ALIAS)
			->set('cmswebsite.authority', fn($c) => new SingleCmsAuthority(
				$c->get(IAccesscontrol::class), $c->get(IConfiguration::class), $c->get(\Base3\ContentManagement\Api\IContentRepository::class)
			), IContainer::SHARED)
			->set(IAuthorizationService::class, 'cmswebsite.authority', IContainer::ALIAS)
			->set(IAuthorizationAdministrationService::class, 'cmswebsite.authority', IContainer::ALIAS)
			->set('middlewares', fn($c) => [
				new SessionMiddleware($c->get(ISession::class)),
				new AccesscontrolMiddleware($c->get(IAccesscontrol::class))
			])
			->set(IMigrationRunner::class, fn($c) => new DatabaseMigrationRunner($c->get(IClassMap::class), $c->get(IDatabase::class)), IContainer::SHARED)
			->set('routes', [
				CliRoute::class,
				ContentManagementRoute::class,
				QueryLegacyRoute::class
			], IContainer::PARAMETER)
			->set('serviceselector', fn($c) => new RoutingServiceSelector($c), IContainer::SHARED)
			->set(IServiceSelector::class, 'serviceselector', IContainer::ALIAS);
	}
}
