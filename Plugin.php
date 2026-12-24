<?php

namespace GradesCom\GradesReviews;

use GradesCom\GradesReviews\Classes\Widgets;
use GradesCom\GradesReviews\Components\GradesWidget;
use GradesCom\GradesReviews\Models\Settings;
use System\Classes\PluginBase;

/**
 * Grades.com Reviews: a settings page for the default widget, a page component and a Twig function.
 *
 * Install into plugins/gradescom/gradesreviews.
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name' => 'Grades.com Reviews',
            'description' => 'Show your Google reviews and reviews from other sites with a Grades.com review widget.',
            'author' => 'Grades.com',
            'icon' => 'icon-star',
            'homepage' => 'https://www.grades.com/integrations',
        ];
    }

    public function registerComponents()
    {
        return [
            GradesWidget::class => 'gradesWidget',
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label' => 'Grades.com Reviews',
                'description' => 'Set the default review widget.',
                'category' => 'Grades.com',
                'icon' => 'icon-star',
                'class' => Settings::class,
                'order' => 500,
                'keywords' => 'reviews widget grades google',
                'permissions' => ['gradescom.gradesreviews.access_settings'],
            ],
        ];
    }

    public function registerPermissions()
    {
        return [
            'gradescom.gradesreviews.access_settings' => [
                'tab' => 'Grades.com Reviews',
                'label' => 'Manage the review widget settings',
            ],
        ];
    }

    public function registerMarkupTags()
    {
        return [
            'functions' => [
                // {{ grades_widget()|raw }} or {{ grades_widget({type: 'carousel', key: '...'})|raw }}
                'grades_widget' => [Widgets::class, 'widget'],
            ],
        ];
    }
}
