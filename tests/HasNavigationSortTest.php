<?php

use LaraZeus\FilamentPluginTools\Tests\Fixtures\NavigationSortPlugin;

beforeEach(function () {
    $this->plugin = new NavigationSortPlugin;
});

it('returns null by default when navigation sort is unset', function () {
    expect($this->plugin->getNavigationSort())->toBeNull()
        ->and($this->plugin->getNavigationSort('App\\Filament\\Resources\\PostResource'))->toBeNull();
});

it('returns the provided default when navigation sort is unset or set to null', function () {
    expect($this->plugin->getNavigationSort(default: 10))->toBe(10)
        ->and($this->plugin->getNavigationSort('App\\Filament\\Resources\\PostResource', 10))->toBe(10);

    $this->plugin->navigationSort(5);
    $this->plugin->navigationSort(null);

    expect($this->plugin->getNavigationSort(default: 10))->toBe(10)
        ->and($this->plugin->getNavigationSort('App\\Filament\\Resources\\PostResource', 10))->toBe(10);
});

it('returns the plugin instance for fluent chaining', function () {
    expect($this->plugin->navigationSort(10))->toBe($this->plugin);
});

it('can set and get a single integer navigation sort including zero and negative values', function () {
    $this->plugin->navigationSort(5);

    expect($this->plugin->getNavigationSort())->toBe(5)
        ->and($this->plugin->getNavigationSort('App\\Filament\\Resources\\PostResource', 10))->toBe(5);

    $this->plugin->navigationSort(0);

    expect($this->plugin->getNavigationSort(default: 10))->toBe(0)
        ->and($this->plugin->getNavigationSort('App\\Filament\\Resources\\PostResource', 10))->toBe(0);

    $this->plugin->navigationSort(-3);

    expect($this->plugin->getNavigationSort(default: 10))->toBe(-3)
        ->and($this->plugin->getNavigationSort('App\\Filament\\Resources\\PostResource', 10))->toBe(-3);
});

it('can resolve navigation sort from a resource map', function () {
    $this->plugin->navigationSort([
        'App\\Filament\\Resources\\DepartmentResource' => 10,
        'App\\Filament\\Pages\\MailInboxPage' => 1,
        'zero-key' => 0,
        'negative-key' => -2,
        'explicit-null' => null,
    ]);

    expect($this->plugin->getNavigationSort('App\\Filament\\Resources\\DepartmentResource', 99))->toBe(10)
        ->and($this->plugin->getNavigationSort('App\\Filament\\Pages\\MailInboxPage', 99))->toBe(1)
        ->and($this->plugin->getNavigationSort('zero-key', 99))->toBe(0)
        ->and($this->plugin->getNavigationSort('negative-key', 99))->toBe(-2)
        ->and($this->plugin->getNavigationSort('explicit-null', 99))->toBeNull()
        ->and($this->plugin->getNavigationSort('missing-key'))->toBeNull()
        ->and($this->plugin->getNavigationSort('missing-key', 99))->toBe(99)
        ->and($this->plugin->getNavigationSort())->toBeNull()
        ->and($this->plugin->getNavigationSort(default: 99))->toBe(99);
});

it('can evaluate a closure returning an int, array, or null', function () {
    $this->plugin->navigationSort(fn (): int => 7);

    expect($this->plugin->getNavigationSort())->toBe(7)
        ->and($this->plugin->getNavigationSort('PostResource', 10))->toBe(7);

    $this->plugin->navigationSort(fn (): array => [
        'PostResource' => 3,
    ]);

    expect($this->plugin->getNavigationSort('PostResource', 10))->toBe(3)
        ->and($this->plugin->getNavigationSort('OtherResource', 10))->toBe(10)
        ->and($this->plugin->getNavigationSort(default: 10))->toBe(10);

    $this->plugin->navigationSort(fn (): ?int => null);

    expect($this->plugin->getNavigationSort())->toBeNull()
        ->and($this->plugin->getNavigationSort('PostResource', 10))->toBe(10);
});

it('passes the resource name to closures and evaluates map value closures lazily', function () {
    $dynamicSort = 1;

    $this->plugin->navigationSort(fn (?string $resource): ?int => match ($resource) {
        'FirstResource' => 1,
        'SecondResource' => 2,
        default => null,
    });

    expect($this->plugin->getNavigationSort('FirstResource', 10))->toBe(1)
        ->and($this->plugin->getNavigationSort('SecondResource', 10))->toBe(2)
        ->and($this->plugin->getNavigationSort('UnknownResource', 10))->toBe(10)
        ->and($this->plugin->getNavigationSort(default: 10))->toBe(10);

    $this->plugin->navigationSort([
        'DynamicResource' => function (?string $resource) use (&$dynamicSort): int {
            return $resource === 'DynamicResource' ? $dynamicSort : 0;
        },
        'NullResource' => fn (): ?int => null,
    ]);

    $dynamicSort = 42;

    expect($this->plugin->getNavigationSort('DynamicResource', 10))->toBe(42)
        ->and($this->plugin->getNavigationSort('NullResource', 10))->toBeNull();
});
