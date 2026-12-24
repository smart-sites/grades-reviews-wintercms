<?php
// Run from the root of a Winter CMS project that has this plugin in plugins/gradescom/gradesreviews:
// php plugins/gradescom/gradesreviews/tests/WinterTest.php
$root = getcwd();
require $root . '/bootstrap/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use GradesCom\GradesReviews\Classes\Widgets;
use GradesCom\GradesReviews\Models\Settings;

$failures = 0;
$check = static function (string $name, bool $ok) use (&$failures): void {
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
    $failures += $ok ? 0 : 1;
};
$loader = '<script src="https://app.grades.com/embed/widget.js" defer></script>';
$manager = System\Classes\PluginManager::instance();
Settings::set('widget_code', '');
Settings::clearInternalCache();
$check('plugin is registered', $manager->hasPlugin('GradesCom.GradesReviews'));
$check('nothing printed without settings', Widgets::widget() === '');
Settings::set('widget_code', '<div data-grades-widget="grid" data-key="k" onclick="x()"></div><script src="https://example.com/evil.js"></script>');
Settings::clearInternalCache();
$check('default widget from settings drops scripts', Widgets::widget() === '<div class="grades-widget" data-grades-widget="grid" data-key="k"></div>' . $loader);

$twig = $app->make('twig.environment.cms') ;
$check('twig function default', trim($twig->createTemplate('{{ grades_widget()|raw }}')->render([])) === '<div class="grades-widget" data-grades-widget="grid" data-key="k"></div>' . $loader);
$check('twig function with settings', str_contains($twig->createTemplate("{{ grades_widget({type: 'list', key: 'abc', theme: 'dark'})|raw }}")->render([]), 'data-grades-widget="list" data-key="abc" data-theme="dark"'));

$components = Cms\Classes\ComponentManager::instance();
$check('component is registered', ltrim($components->resolve('gradesWidget'), '\\') === GradesCom\GradesReviews\Components\GradesWidget::class);
$component = $components->makeComponent('gradesWidget', null, ['type' => 'pill']);
$check('component with only a type uses the default key', str_contains($component->html(), 'data-grades-widget="pill" data-key="k"'));
$component = $components->makeComponent('gradesWidget', null, []);
$check('component default', $component->html() === '<div class="grades-widget" data-grades-widget="grid" data-key="k"></div>' . $loader);
$component = $components->makeComponent('gradesWidget', null, ['code' => '<div data-grades-widget="badge" data-key="k9"></div>']);
$check('component code', str_contains($component->html(), 'data-grades-widget="badge" data-key="k9"'));
$fields = Settings::instance()->getFieldConfig();
$check('settings form has the widget code field', isset($fields->fields['widget_code']));
echo $failures ? "$failures failed\n" : "All passed\n";
