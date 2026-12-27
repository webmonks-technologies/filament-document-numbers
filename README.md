# Document Numbers for Filament

See the invoice and document number counters of your Laravel app in your Filament panel, and move a counter forward when numbers were used somewhere else.

[![Version](https://img.shields.io/packagist/v/webmonks/filament-document-numbers.svg?style=flat-square)](https://packagist.org/packages/webmonks/filament-document-numbers)
[![Downloads](https://img.shields.io/packagist/dt/webmonks/filament-document-numbers.svg?style=flat-square)](https://packagist.org/packages/webmonks/filament-document-numbers)
[![Tests](https://img.shields.io/github/actions/workflow/status/webmonks-technologies/filament-document-numbers/tests.yml?branch=main&style=flat-square&label=tests)](https://github.com/webmonks-technologies/filament-document-numbers/actions)
![Filament](https://img.shields.io/badge/Filament-4%20and%205-fdae4b?style=flat-square)

![The list of number series](docs/list.png)

It is the Filament page for [Laravel Document Numbers](https://github.com/webmonks-technologies/laravel-document-numbers), which creates the numbers.

## Versions

| Filament | Laravel | PHP |
|---|---|---|
| 5 | 11.28 to 13 | 8.2 or newer |
| 4 | 11.28 to 13 | 8.2 or newer |

Laravel 11 no longer gets security fixes, and Composer may refuse to install it. Use Laravel 12 or 13 for new projects.

## Setup

### 1. Install

```bash
composer require webmonks/filament-document-numbers
php artisan migrate
```

This also installs the package that creates the numbers. If you do not use it yet, start with [its README](https://github.com/webmonks-technologies/laravel-document-numbers#readme).

### 2. Add the plugin to your panel

```php
use Webmonks\FilamentDocumentNumbers\DocumentNumbersPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(DocumentNumbersPlugin::make());
}
```

### 3. Choose who can open it

The page stays hidden from everyone until you define this gate.

```php
// app/Providers/AppServiceProvider.php, in boot()
Gate::define('manageDocumentNumbers', fn ($user) => $user->is_admin);
```

**The page shows every series in the app, also in a panel with tenants.** Give access to administrators of the whole app, and not to the customers of one tenant.

## Move a counter forward

Say you issued invoices up to 412 in another program. Choose **Move forward** next to the series and enter 412. The next invoice gets 413.

A counter cannot move back, because that would create duplicate numbers. Series cannot be deleted from the panel either.

A series appears in the list after its first number is used. To set the start of a new series, call `DocumentNumber::continueFrom()` in your code.

## Options

```php
DocumentNumbersPlugin::make()
    ->navigationGroup('Settings')
    ->navigationSort(90)
    ->hideCredit() // removes the "Built by" line under the page
```

## About WebMonks Technologies

<a href="https://webmonks.in"><img src="docs/webmonks-technologies.png" alt="WebMonks Technologies" height="48"></a>

[WebMonks Technologies](https://webmonks.in) has built web apps, mobile apps and SaaS products since 2015, from Ahmedabad, India. Need help with a Laravel or Filament project? [Get in touch](https://webmonks.in) or email [info@webmonks.in](mailto:info@webmonks.in).

Our other Filament packages: [Encrypted API Logs for Filament](https://github.com/webmonks-technologies/filament-encrypted-api-logs), [India Fields for Filament](https://github.com/webmonks-technologies/filament-india). All our packages: [github.com/webmonks-technologies](https://github.com/webmonks-technologies).
