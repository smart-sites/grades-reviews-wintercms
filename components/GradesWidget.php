<?php

namespace GradesCom\GradesReviews\Components;

use Cms\Classes\ComponentBase;
use GradesCom\GradesReviews\Classes\WidgetCode;
use GradesCom\GradesReviews\Classes\Widgets;

/**
 * The "Grades.com Reviews" page component: {% component 'gradesWidget' %}
 */
class GradesWidget extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Grades.com Reviews',
            'description' => 'Shows a Grades.com review widget.',
        ];
    }

    public function defineProperties()
    {
        return [
            'code' => [
                'title' => 'Widget code',
                'description' => 'The code from Grades.com > Review Widgets. Leave empty to show the default widget from the settings page.',
                'type' => 'text',
                'default' => '',
            ],
            'type' => [
                'title' => 'Layout',
                'description' => 'The layout from the widget code (data-grades-widget), used with the widget key when no code is given.',
                'type' => 'string',
                'default' => '',
            ],
            'key' => [
                'title' => 'Widget key',
                'description' => 'The widget key from the widget code (data-key).',
                'type' => 'string',
                'default' => '',
            ],
        ];
    }

    /**
     * The widget embed for this component.
     */
    public function html(): string
    {
        $code = (string) $this->property('code');

        if (trim($code) !== '') {
            return Widgets::widget($code);
        }

        $type = (string) $this->property('type');
        $key = (string) $this->property('key');

        if ($type === '' && $key === '') {
            return Widgets::widget();
        }

        // A component that gives only one of the two takes the other from the default widget.
        $defaults = Widgets::defaults();

        return WidgetCode::embed(WidgetCode::fromParams([
            'type' => $type !== '' ? $type : ($defaults['grades-widget'] ?? ''),
            'key' => $key !== '' ? $key : ($defaults['key'] ?? ''),
        ]));
    }
}
