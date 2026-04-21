# afea/filament-popup

Popup module for the Afea Filament CMS package ecosystem.

Ships:

- `Popup` model — content + image, display rules, target-page matching
- `PopupTriggerType` enum: `immediate`, `delay`, `scroll`, `exit_intent`
- Filament v4 `PopupResource` with RichEditor (shares `afea-cms.rich_content.blocks`)
- `PopupPlugin` for panel registration
- `afea:install:popup` installer

## Installation

```bash
composer require afea/filament-popup
php artisan afea:install:popup
```

Register in `AdminPanelProvider`:

```php
->plugin(\Afea\Cms\Popup\Filament\PopupPlugin::make())
```

## Picking the right popup on the front-end

```php
use Afea\Cms\Popup\Models\Popup;

$popups = Popup::active()
    ->orderBy('order')
    ->get()
    ->filter(fn (Popup $popup) => $popup->matchesPath(request()->path()));
```

`matchesPath()` honors both `target_pages` and `exclude_pages`, supporting `*` and `/prefix/*` globs. Exclusions win over inclusions.

## Three common scenarios

### 1. Show once per visitor

Toggle `show_once`. Store a cookie on dismiss and skip the popup if present — the flag is just a signal for your front-end.

### 2. Custom trigger thresholds

`display_rules` is freeform JSON. The default schema ships with `trigger_type`, `delay_seconds`, `scroll_percentage`, `target_pages`, `exclude_pages`. Add your own keys (e.g. `device: ['mobile']`) by extending the form.

### 3. Override the Popup model

```php
class Popup extends \Afea\Cms\Popup\Models\Popup
{
    public function scopeForLocale(Builder $q, string $locale): Builder
    {
        return $q->whereJsonContains('display_rules->locales', $locale);
    }
}
```

```php
'models' => ['popup' => \App\Models\Popup::class],
```
