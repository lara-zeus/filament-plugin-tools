---
title: Has Navigation Sort
weight: 2
---

## Navigation Sort

This allows your users to customize the navigation sort order for your plugin's resources and pages.

First, add the trait (and `EvaluatesClosures`) to your plugin:

```php
use Filament\Contracts\Plugin;
use Filament\Support\Concerns\EvaluatesClosures;
use LaraZeus\FilamentPluginTools\Concerns\HasNavigationSort;
use LaraZeus\FilamentPluginTools\FilamentPluginTools;

class MyAwesomePlugin extends FilamentPluginTools implements Plugin
{
    use EvaluatesClosures;
    use HasNavigationSort;
}
```

Then in your resource or page:

```php
public static function getNavigationSort(): ?int
{
    return MyAwesomePlugin::get()->getNavigationSort(static::class, 10);
}
```

Users can pass a map of resource/page keys or FQCNs, a single integer, a `Closure`, or `null`:

```php
public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugins([
            MyAwesomePlugin::make()
                ->navigationSort([
                    DepartmentResource::class => 10,
                    MailInboxPage::class => 1,
                ]),
            // Or a single base sort integer:
            // ->navigationSort(5)
            // Or a Closure returning an int, array, or null:
            // ->navigationSort(fn (): array => [DepartmentResource::class => 10])
            // ->navigationSort(fn (?string $resource): ?int => $resource === MailInboxPage::class ? 1 : null)
            // ->navigationSort(null)
        ]);
}
```
