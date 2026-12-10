# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Laravel Sections is a package for managing customizable content sections in Laravel applications. It integrates with Filament (formerly Nova) for admin management and uses Spatie Media Library for image handling.

## Development Commands

```bash
# Install dependencies
composer install
npm install

# Build CSS assets (compiles src/css/*.css into dist/sections.css)
npx mix

# Watch for CSS changes during development
npx mix watch

# Publish assets to a Laravel project (run from the project using this package)
php artisan vendor:publish --provider="JoliMardi\MySections\MySectionsServiceProvider" --tag="assets"
```

## Architecture

### Namespace
All classes use the namespace `JoliMardi\MySections`.

### Service Provider
`src/MySectionsServiceProvider.php` registers:
- Views from `src/views` with namespace `section`
- Blade directive `@mySection($data, $key)` for rendering sections
- Blade components: `<x-section>`, `<x-section-button>`, `<x-video-inline>`, `<x-video-popup>`
- Publishable resources: assets, Nova files, migrations, views

### View Resolution Order
Components check views in this priority:
1. `views/components/section.blade.php` (project override)
2. `views/vendor/laravel-sections/components/section.blade.php` (published views)
3. `section::components.section` (package default)

### Models (in src/Models/)
- `Section` - Main content model using `sections_content` table, integrates with Spatie Media Library
- `SectionTemplate` - Defines available section templates
- `SectionMaxWidth` - Defines max-width options

### CSS Build System
Uses Laravel Mix with PostCSS plugins (postcss-custom-properties, postcss-nesting, autoprefixer). Individual CSS files in `src/css/` are compiled and concatenated into `dist/sections.css`.

To add a new CSS file:
1. Create the file in `src/css/`
2. Add it to `webpack.mix.js` in both the postCss chain and the styles array
3. Run `npx mix`

### Enums
Default enums are in `src/Enums/Defaults/`. The ServiceProvider creates aliases so you always use `JoliMardi\MySections\Enums\X`:
- `SectionsButtonTypes` - Button type options
- `SectionsButtonIcons` - Button icon options
- `SectionsMaxWidths` - Max width presets
- `SectionsTemplates` - Template definitions

The alias system automatically resolves to `App\Enums\X` if it exists, otherwise to the package default.

To customize enums, publish them with the custom command (transforms namespace automatically):
```bash
php artisan mysections:publish-enums
php artisan mysections:publish-enums --force  # Overwrite existing
```

Usage (always use the package namespace, it resolves automatically):
```php
use JoliMardi\MySections\Enums\SectionsButtonTypes;

SectionsButtonTypes::array();  // Get all options
SectionsButtonTypes::Primary->value;  // Get value
```
