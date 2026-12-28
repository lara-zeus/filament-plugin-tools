<?php

namespace LaraZeus\FilamentPluginTools\Tests\Fixtures;

use Filament\Support\Concerns\EvaluatesClosures;
use LaraZeus\FilamentPluginTools\Concerns\HasNavigationSort;
use LaraZeus\FilamentPluginTools\FilamentPluginTools;

class NavigationSortPlugin extends FilamentPluginTools
{
    use EvaluatesClosures;
    use HasNavigationSort;
}
