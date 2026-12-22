<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Test;

use Base3\CoreFoundation\Accesscontrol\Api\IAccesscontrol;
use Base3\Core\Accesscontrol\Selected\SelectedAccesscontrol;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationAdministrationService;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationService;
use Base3\CmsWebsite\Auth\SingleCmsAuthority;
use Base3\CoreFoundation\Api\IContainer;
use Base3\CoreFoundation\Configuration\Api\IConfiguration;
use Base3\Core\BaseAssetResolver;
use Base3\Core\ServiceLocator;
use Base3\Core\MvcView;
use Base3\Core\ModuleRegistry;
use Base3\CoreFoundation\Language\Api\ILanguage;
use Base3\Core\Language\MultiLang\MultiLang;
use Base3\CoreFoundation\Session\Api\ISession;
use Base3\Core\Session\PhpSession\PhpSession;
use Base3\CoreFoundation\ServiceSelector\Api\IServiceSelector;
use Base3\Core\ServiceSelector\Routing\RoutingServiceSelector;
use Base3\Base3Tools\Status\Api\IStatusHandler;
use Base3\Base3Tools\Status\File\FileStatusHandler;
use Base3\Base3Tools\Status\StatusHandlerProxy;
use Base3\CmsWebsite\CmsWebsitePlugin;
use PHPUnit\Framework\TestCase;

final class CmsWebsiteTest extends TestCase {

	private const PAGES = ['index', 'about', 'services', 'projects', 'journal', 'contact'];

	public function testPluginAndModuleNames(): void {
		self::assertSame('cmswebsiteplugin', CmsWebsitePlugin::getName());
	}

	public function testProjectCompositionProvidesFrameworkLanguageAndRouting(): void {
		$configuration = $this->createMock(IConfiguration::class);
		$configuration->method('get')->willReturnCallback(static fn($name) => $name === 'language' ? ['main' => 'de', 'languages' => ['de', 'en']] : []);
		$container = new ServiceLocator();
		ServiceLocator::useInstance($container);
		$container->set(IConfiguration::class, $configuration, IContainer::SHARED);

		(new CmsWebsitePlugin($container))->init();

		self::assertInstanceOf(MultiLang::class, $container->get(ILanguage::class));
		self::assertSame('de', $container->get(ILanguage::class)->getLanguage());
		self::assertSame(['de', 'en'], $container->get(ILanguage::class)->getLanguages());
		self::assertInstanceOf(SingleCmsAuthority::class, $container->get(IAuthorizationService::class));
		self::assertInstanceOf(SingleCmsAuthority::class, $container->get(IAuthorizationAdministrationService::class));
		self::assertInstanceOf(RoutingServiceSelector::class, $container->get(IServiceSelector::class));
		self::assertInstanceOf(BaseAssetResolver::class, $container->get(\Base3\CoreFoundation\Api\IAssetResolver::class));
	}

	public function testProjectUsesNativeAuthenticationSessionAndExistingFileStatusHandler(): void {
		$container = new ServiceLocator();
		ServiceLocator::useInstance($container);
		$container->set(IConfiguration::class, $this->createMock(IConfiguration::class), IContainer::SHARED);

		(new CmsWebsitePlugin($container))->init();

		$status = $container->get('statushandler');
		self::assertInstanceOf(FileStatusHandler::class, $status);
		self::assertSame($status, $container->get(IStatusHandler::class));
		self::assertNull($status->get('privacy'));
		self::assertSame('Ok', $status->checkDependencies()['depending_services']);
		self::assertFalse($container->has('microservicehelper'));
		self::assertInstanceOf(SelectedAccesscontrol::class, $container->get(IAccesscontrol::class));
		self::assertInstanceOf(PhpSession::class, $container->get(ISession::class));
	}

	public function testLocalStatusHandlerReplacesLegacyProxyRegardlessOfRegistrationOrder(): void {
		foreach ([true, false] as $legacyFirst) {
			$container = new ServiceLocator();
			ServiceLocator::useInstance($container);
			$container->set(IConfiguration::class, $this->createMock(IConfiguration::class), IContainer::SHARED);

			$registerLegacyDefault = static function() use ($container): void {
				$container->set('statushandler', fn() => new StatusHandlerProxy(null), IContainer::SHARED | IContainer::NOOVERWRITE);
				$container->set(IStatusHandler::class, 'statushandler', IContainer::ALIAS);
			};

			if ($legacyFirst) $registerLegacyDefault();
			(new CmsWebsitePlugin($container))->init();
			if (!$legacyFirst) $registerLegacyDefault();

			$status = $container->get('statushandler');
			self::assertInstanceOf(FileStatusHandler::class, $status);
			self::assertSame($status, $container->get(IStatusHandler::class));
			self::assertNull($status->get('privacy'));
		}
	}

}
