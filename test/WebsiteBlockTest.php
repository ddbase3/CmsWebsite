<?php declare(strict_types=1);

$root = dirname(__DIR__, 3);
foreach (['ROOT' => '', 'PLUGIN' => 'plugin/', 'TEST' => 'test/', 'TMP' => 'tmp/'] as $name => $suffix) {
	if (!defined('DIR_' . $name)) define('DIR_' . $name, $root . '/' . $suffix);
}
require DIR_ROOT . 'bootstrap/Autoloader.php';
\Base3\Bootstrap\Autoloader::register();

use Base3\ContentManagement\Content\StructuredContentFields;
use Base3\Core\MvcView;
use Base3\Core\ModuleRegistry;
use Base3\CoreFoundation\Language\Api\ILanguage;

$language = new class implements ILanguage {
	public function getLanguage(): string { return 'de'; }
	public function setLanguage(string $language) {}
	public function getLanguages(): array { return ['de', 'en']; }
};
$view = new MvcView($language);
$modules = new ModuleRegistry();
$count = 0;
foreach (glob(__DIR__ . '/../src/Content/CmsWebsite*Content.php') as $file) {
	$class = 'Base3\\CmsWebsite\\Content\\' . basename($file, '.php');
	$type = new $class($view, $modules);
	$fields = [];
	foreach ($type->getFields() as $key => $kind) $fields[$key] = $kind === 'url' ? '/index.php?name=about' : '<script>unsafe</script>';
	foreach (['de', 'en'] as $locale) {
		$definition = $type->getEditorDefinition($locale);
		if (array_keys($definition['fields']) !== array_keys($type->getFields())) throw new RuntimeException('Incomplete labels: ' . $class);
	}
	StructuredContentFields::validate($type, $fields);
	$html = $type->render(['fields' => $fields], []);
	if (str_contains($html, '<script>') || !str_contains($html, '&lt;script&gt;')) throw new RuntimeException('Unsafe rendering: ' . $class);
	$count++;
}
foreach (['javascript:alert(1)', '//example.org', '/\\example.org', "https://example.org/\n"] as $url) {
	if (StructuredContentFields::validUrl($url)) throw new RuntimeException('Unsafe URL accepted.');
}
if ($count !== 23) throw new RuntimeException('Unexpected website block count.');
echo 'Website block rendering and translations passed: ' . $count . PHP_EOL;
