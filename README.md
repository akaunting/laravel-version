# Version management package for Laravel

[![Tests](https://github.com/akaunting/laravel-version/actions/workflows/tests.yml/badge.svg)](https://github.com/akaunting/laravel-version/actions/workflows/tests.yml)
[![Downloads](https://poser.pugx.org/akaunting/laravel-version/d/total.svg)](https://github.com/akaunting/laravel-version)
[![StyleCI](https://styleci.io/repos/101269981/shield?style=flat&branch=master)](https://styleci.io/repos/101269981)
[![License](https://poser.pugx.org/akaunting/laravel-version/license.svg)](LICENSE.md)

This is a [SemVer](https://semver.org) compatible version management package for any software built on Laravel.

## Requirements

- PHP 5.5.9 or higher
- Laravel 5.2 or higher (tested on Laravel 12 and 13)

## Getting Started

### 1. Install

Run the following command:

```bash
composer require akaunting/laravel-version
```

### 2. Register (for Laravel < 5.5)

On Laravel 5.5 and higher the service provider and the `Version` facade are registered automatically through package discovery.

On older versions, register the service provider in `config/app.php`:

```php
Akaunting\Version\Provider::class,
```

Add the alias if you want to use the facade:

```php
'Version' => Akaunting\Version\Facade::class,
```

### 3. Publish

Publish the config file:

```bash
php artisan vendor:publish --tag=version
```

### 4. Configure

Change the version information of your app in the `config/version.php` file:

```php
return [
    'name'   => 'My App',
    'code'   => 'Start',
    'major'  => '1',
    'minor'  => '0',
    'patch'  => '0',
    'build'  => '',
    'status' => 'Stable',
    'date'   => '10-August-2017',
    'time'   => '15:30',
    'zone'   => 'GMT +3',
];
```

## Usage

### Helper

```php
version('short');     // 1.0.0
version()->short();   // 1.0.0
version('release');   // 1.0
version('full');      // 1.0.0+567 (1.0.0 when build is empty)
version('long');      // My App 1.0.0 Stable [ Start ] 10-August-2017 15:30 GMT +3
```

Calling `version()` without an argument returns the `Akaunting\Version\Version` instance. Only the methods listed below are accepted as a string argument; anything else throws an `InvalidArgumentException`.

> **Note:** The helper is only defined when no other `version()` function exists. If another package or your own code defines a global `version()` function first, that one is used instead of this helper, without any error. In that case use the [facade](#facade) or [dependency injection](#dependency-injection), which always work.

### Facade

```php
use Akaunting\Version\Facade as Version;

Version::short();
```

### Dependency injection

```php
use Akaunting\Version\Version;

public function show(Version $version)
{
    return $version->short();
}
```

### Blade

```blade
<footer>{{ version('short') }}</footer>
```

> **Security:** `long()` reveals the exact version, build and release date of your application, which helps attackers look up known vulnerabilities. Show only `short()` or `release()` on public pages, and keep `long()` and `full()` for admin panels, logs and the console.

### Artisan command

```bash
php artisan version                  # My App 1.0.0 Stable [ Start ] 10-August-2017 15:30 GMT +3
php artisan version --format=short   # 1.0.0
php artisan version --format=full    # 1.0.0+567
```

`--format` accepts any of the [available methods](#available-methods) and defaults to `long`. An unknown format exits with code `1`, so the command can be used safely in CI/CD scripts:

```bash
APP_VERSION=$(php artisan version --format=short)
```

### Artisan about

On Laravel 9.21 and higher the version information is added to the `php artisan about` command:

```bash
php artisan about --only=version
```

```text
  Version ............................................................
  Code ........................................................ Start
  Name ....................................................... My App
  Released .............................. 10-August-2017 15:30 GMT +3
  Status ..................................................... Stable
  Version ..................................................... 1.0.0
```

### Available methods

| Method      | Example output                                              |
|-------------|-------------------------------------------------------------|
| `name()`    | `My App`                                                    |
| `code()`    | `Start`                                                     |
| `major()`   | `1`                                                         |
| `minor()`   | `0`                                                         |
| `patch()`   | `0`                                                         |
| `build()`   | `''`                                                        |
| `status()`  | `Stable`                                                    |
| `date()`    | `10-August-2017`                                            |
| `time()`    | `15:30`                                                     |
| `zone()`    | `GMT +3`                                                    |
| `release()` | `1.0`                                                       |
| `short()`   | `1.0.0`                                                     |
| `full()`    | `1.0.0+567` (`1.0.0` when `build` is empty)                 |
| `long()`    | `My App 1.0.0 Stable [ Start ] 10-August-2017 15:30 GMT +3` |

> **Note:** `full()` appends the build metadata with a `+` sign, as defined by [SemVer](https://semver.org/#spec-item-10). Build metadata must be ignored when comparing versions, but PHP's `version_compare()` does not ignore it (`version_compare('1.0.0+567', '1.0.0')` returns `1`). Use `short()` to compare versions:
>
> ```php
> if (version_compare(version('short'), '2.0.0', '>=')) {
>     // ...
> }
> ```
>
> A `+` is decoded as a space in URL query strings, so encode the value with `urlencode()` before putting it in a URL.

## Testing

```bash
composer test
```

## Changelog

Please see [Releases](../../releases) for more information what has changed recently.

## Contributing

Pull requests are more than welcome. You must follow the PSR coding standards.

## Security

If you discover any security related issues, please email <security@akaunting.com> instead of using the issue tracker.

## Credits

- [Denis Duliçi](https://github.com/denisdulici)
- [Cüneyt Şentürk](https://github.com/cuneytsenturk)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [LICENSE](LICENSE.md) for more information.
