# Grades.com Reviews for Winter CMS

Show your Google reviews and reviews from other sites on your Winter CMS site with a Grades.com review widget, set up
on a settings page and added with a page component or a Twig function. Reviews update on their own, so new reviews
appear without editing your pages.

![Grades.com review carousel widget: Google review cards with star ratings and a 4.1 average from 260 reviews](https://raw.githubusercontent.com/smart-sites/grades-reviews-wintercms/main/assets/screenshot.png)

## Layouts

Choose the design in Grades.com; the plugin shows whichever one you pick:

- Rating badge
- Review button
- Carousel
- Grid
- List with replies
- Spotlight quote
- Floating badge

See them all at [grades.com/widgets](https://www.grades.com/widgets).

## Requirements

- Winter CMS 1.2
- A Grades.com plan with Review Widgets (Starter and up)

## Installation

```
composer require gradescom/wn-gradesreviews-plugin
php artisan winter:up
```

The plugin installs into `plugins/gradescom/gradesreviews`. To install by hand, download the latest release and unzip
it into that folder.

## Setup

1. In Grades.com, open [Review Widgets](https://my.grades.com/review-widgets), choose a design and copy its code.
2. In the Winter back end, go to Settings > Grades.com Reviews, paste the code into "Default widget code" and save.
3. Add the "Grades.com Reviews" component to a page or layout, or add `{{ grades_widget()|raw }}` to any CMS template.

## Component

Attach the component to a page, layout or partial and print it:

```twig
[gradesWidget]
==
{% component 'gradesWidget' %}
```

With no properties it shows the default widget. For another widget on one page, set its properties:

```twig
[gradesWidget]
type = "grid"
key = "YOUR_WIDGET_KEY"
==
{% component 'gradesWidget' %}
```

`type` is the layout (`data-grades-widget` in the code) and `key` is the widget key (`data-key`); a component that
gives only one of the two takes the other from the default widget. `code` takes the whole pasted code.

## Twig function

```twig
{{ grades_widget()|raw }}
{{ grades_widget({type: 'carousel', key: 'YOUR_WIDGET_KEY', theme: 'dark'})|raw }}
```

## Tests

```
php tests/WidgetCodeTest.php
```

From the root of a Winter CMS project that has the plugin installed, `php plugins/gradescom/gradesreviews/tests/WinterTest.php`
runs the settings, the component and the Twig function inside Winter.

## Privacy and security

Only the widget's settings (the `data-*` attributes of the widget element) are used from pasted code. Scripts, styles
and any other markup in the pasted code are never printed, and every value is escaped.

The page loads the Grades.com loader (`https://app.grades.com/embed/widget.js`), and the visitor's browser loads the
widget from app.grades.com. The loader sets no cookies.

No API key is needed. The key in the widget code is a publishable key that only reads public reviews.

## Support

- Integrations: [grades.com/integrations](https://www.grades.com/integrations)
- Help: support@grades.com
- Bugs: [GitHub issues](https://github.com/smart-sites/grades-reviews-wintercms/issues)

## License

MIT; see `LICENSE`. The widget loaded from app.grades.com is part of the Grades.com service and is covered by the
[Grades.com Terms](https://www.grades.com/terms), not by this license.
