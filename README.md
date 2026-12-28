<p align="center">
  <a href="https://larazeus.com/filament-plugin-tools">
    <img src="https://larazeus.com/images/zeus.webp" alt="Lara Zeus Filament Plugin Tools" />
  </a>
</p>

<h3 align="center">A set of reusable traits and tools to configure your Filament plugins.</h3>

<p align="center">
  <a href="https://demo.larazeus.com">Live Demo</a>
  ·
  <a href="https://larazeus.com/filament-plugin-tools">Documentation</a>
  ·
  <a href="https://discord.com/channels/883083792112300104/1282764457872719903">Discord</a>
  ·
  <a href="https://github.com/lara-zeus/filament-plugin-tools/issues">Report Issue</a>
</p>

<p align="center">

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lara-zeus/filament-plugin-tools.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/filament-plugin-tools)
[![Tests](https://img.shields.io/github/actions/workflow/status/lara-zeus/filament-plugin-tools/run-tests.yml?label=tests&style=flat-square&branch=3.x)](https://github.com/lara-zeus/filament-plugin-tools/actions?query=workflow%3Arun-tests+branch%3A3.x)
[![Code Style](https://img.shields.io/github/actions/workflow/status/lara-zeus/filament-plugin-tools/fix-php-code-style-issues.yml?label=code-style&style=flat-square&branch=3.x)](https://github.com/lara-zeus/filament-plugin-tools/actions?query=workflow%3Afix-php-code-style-issues+branch%3A3.x)
[![Total Downloads](https://img.shields.io/packagist/dt/lara-zeus/filament-plugin-tools.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/filament-plugin-tools)
[![Total Stars](https://img.shields.io/github/stars/lara-zeus/filament-plugin-tools?style=flat-square)](https://github.com/lara-zeus/filament-plugin-tools)
[![Plumb score](https://plumbphp.dev/badges/lara-zeus/filament-plugin-tools/composite.svg)](https://plumbphp.dev/lara-zeus/filament-plugin-tools)

</p>

<p align="center">
  <em>If you find Filament Plugin Tools useful, please consider giving it a star ⭐</em>
</p>

---

## Table of Contents

- [Overview](#overview)
- [Support Filament](#support-filament)
- [Features](#features)
- [Compatibility & Requirements](#compatibility--requirements)
- [Quick Start](#quick-start)
- [Testing & Quality Checks](#testing--quality-checks)
- [Support & Community](#support--community)
- [Contributing & Security](#contributing--security)
- [Credits & License](#credits--license)

---

## Overview

**Lara Zeus Filament Plugin Tools** is built on the [TALL stack](https://tallstack.dev/) and [Filament](https://filamentphp.com). It provides a collection of reusable traits and base utilities so plugin authors can expose consistent resource, navigation, model, enum, and upload configuration options.

---

## Support Filament

<a href="https://github.com/sponsors/danharrin">
  <img alt="Sponsor Filament" src="https://larazeus.com/images/filament-sponsor-banner.webp" />
</a>

---

## Features

### Plugin Configuration Traits
- **Navigation & Badges** — Configure navigation group labels, navigation sort order, navigation badges, and global search visibility (`HasNavigationGroupLabel`, `HasNavigationSort`, `HasNavigationBadges`, `CanDisableBadges`, `CanGloballySearch`).
- **Resources & Actions** — Hide or disable plugin resources, override resource classes, and toggle sticky actions (`HasResources`, `CanHideResources`, `CanDisableResources`, `CanStickyActions`).
- **Models, Enums & Uploads** — Let users swap models, enums, route name prefixes, and upload disks/directories (`HasModels`, `HasEnums`, `HasRouteNamePrefix`, `HasUploads`).

---

## Compatibility & Requirements

| Filament Plugin Tools Version | Filament Version |
| :--- | :--- |
| `v3.x` | `v5.x` |
| `v2.x` | `v4.x` |
| `v1.x` | `v3.x` |

- **PHP**: `^8.2`

---

## Quick Start

> [!TIP]
> Want a pre-configured starter project? Check out the [Zeus Starter Kit](https://github.com/lara-zeus/zeus).

### 1. Install via Composer

```bash
composer require lara-zeus/filament-plugin-tools
```

### 2. Add Traits to Your Filament Plugin

Extend `FilamentPluginTools` and include the traits your plugin needs:

```php
use Filament\Contracts\Plugin;
use LaraZeus\FilamentPluginTools\Concerns\HasNavigationGroupLabel;
use LaraZeus\FilamentPluginTools\FilamentPluginTools;

class MyAwesomePlugin extends FilamentPluginTools implements Plugin
{
    use HasNavigationGroupLabel;

    protected string $pluginId = 'my-awesome-plugin';
}
```

### 3. Configure in Your Filament Panel

Users can then configure your plugin in their panel provider (e.g. `AdminPanelProvider`):

```php
->plugins([
    MyAwesomePlugin::make()
        ->navigationGroupLabel('Awesome'),
])
```

For all available traits and customization options, see the **[Full Documentation](https://larazeus.com/filament-plugin-tools)**.

---

## Testing & Quality Checks

To run the test suite, static analysis, and code-style checks locally:

```bash
# Run Pest test suite and PHPStan
composer test

# Run Pest test suite only
composer test:pest

# Run PHPStan / Larastan static analysis
composer test:phpstan

# Check & format code style with Laravel Pint
composer pint
```

---

## Support & Community

- **Documentation**: [larazeus.com/filament-plugin-tools](https://larazeus.com/filament-plugin-tools)
- **Live Demo**: [demo.larazeus.com](https://demo.larazeus.com)
- **Discord**: [Join our Discord channel](https://discord.com/channels/883083792112300104/1282764457872719903)
- **GitHub Issues**: [Open an issue](https://github.com/lara-zeus/filament-plugin-tools/issues)
- **Contact**: [larazeus.com/contact-us](https://larazeus.com/contact-us)

---

## Contributing & Security

- **Changelog**: See [CHANGELOG.md](CHANGELOG.md) for recent releases and changes.
- **Contributing**: See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on submitting pull requests.
- **Security**: If you discover a security vulnerability, please email `info@larazeus.com` instead of using the public issue tracker.

---

## Credits & License

- [Lara Zeus](https://github.com/atmonshi)
- [All Contributors](../../contributors)

Licensed under the **MIT License**. See [LICENSE.md](LICENSE.md) for details.
