<?php

namespace GradesCom\GradesReviews\Models;

use Model;

/**
 * The default widget code, kept in the system settings table. It is checked every time a widget is printed:
 * only the widget settings in it are used, never scripts.
 */
class Settings extends Model
{
    public $implement = ['System.Behaviors.SettingsModel'];

    public $settingsCode = 'gradescom_gradesreviews_settings';

    public $settingsFields = 'fields.yaml';

}
