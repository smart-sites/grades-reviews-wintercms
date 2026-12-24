<?php

namespace GradesCom\GradesReviews\Classes;

use GradesCom\GradesReviews\Models\Settings;

/**
 * Prints Grades.com review widgets.
 */
final class Widgets
{
    /**
     * The widget embed for the given input, or the default widget from the settings page.
     *
     * @param mixed $input Embed code, a settings map such as ['type' => 'carousel', 'key' => '...'], or nothing.
     */
    public static function widget($input = null): string
    {
        $settings = ($input === null || $input === '' || $input === [])
            ? self::defaults()
            : WidgetCode::settings($input);

        return WidgetCode::embed($settings);
    }

    /**
     * The default widget settings from Settings > Grades.com Reviews.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        $code = Settings::get('widget_code');

        return WidgetCode::parse(\is_string($code) ? $code : '');
    }
}
