# Laravel Livewire Tables Demo

A small Laravel app that demos [rappasoft/laravel-livewire-tables](https://github.com/rappasoft/laravel-livewire-tables) v3 features on Livewire 4 and Laravel 12 against seeded SQLite data. The package also retains Livewire 3 support.

Public demo: [tables.rappasoft.com](https://tables.rappasoft.com), with [Tailwind](https://tables.rappasoft.com/tailwind), [Bootstrap 4](https://tables.rappasoft.com/bootstrap-4) and [Bootstrap 5](https://tables.rappasoft.com/bootstrap-5) examples.

Choose Arabic from the Locale menu to try the translated controls and selection prompts, or [open Bootstrap 5 in Arabic](https://tables.rappasoft.com/bootstrap-5?chosenLocale=ar).

## Published package

`composer.json` requires Tables `^3.12` from Packagist. The lockfile pins v3.12.0. Use `composer install` with Laravel 12.78+ and Livewire 4.4.14+ within their respective major versions. No sibling checkout is needed. On upgrades, check the installed version against the published tag, run the test suite, then review and apply any pending migrations before serving requests.

## Setup

```bash
cp .env.example .env
composer install
php artisan key:generate
npm ci && npm run build
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The default seeder uses a local placeholder when an avatar file is missing and runs without network access. Use only synthetic demo data. Existing demo databases need `php artisan migrate` for article ordering and news activation. Existing article IDs and publication flags are preserved. User exports contain only the selected demo IDs.

The local Herd site is `http://tables-livewire4.test` (`herd link tables-livewire4 --isolate=8.4 --update-env`). The existing `tables.test` points to a separate scratch demo. The demo displays its installed Tables and Livewire versions; the package's v3 version is separate from Livewire's major version.

## Three generations in one table

The [relationship types demo](https://tables.rappasoft.com/relationship-types) uses `parent.name` and `parent.parent.name` to join the users table twice. The default view lists users with both relatives first, ordered by user ID. Fresh seeds include Jamie Rivera, whose parent is Morgan Rivera and whose grandparent is Ada Rivera. Search for Ada Rivera and look for Jamie’s row, or select Grandparent to change the sort order.

Existing databases use their own family relationships. This example needs no migration or reseeding. Rows with missing relatives remain visible with a fallback label.

Thanks to [Florent Aeby (@faeby)](https://github.com/rappasoft/laravel-livewire-tables-demo/pull/30) for proposing the nested example.

## Checks

```bash
composer validate --strict
composer audit --locked
npm audit
npm run build
php artisan test
```

Browser checks should exercise the table selector, search, filters, pagination, bulk actions, column selection and drag-and-save reordering on `/tailwind`, plus the feature pages below.

## Routes

| Route | Description |
|---|---|
| `/` | Landing page linking to all demos |
| `/new-features` | Overview of v3 feature cards with code snippets |
| `/tailwind` | Full-featured table: filters, bulk actions, column select, reordering |
| `/bootstrap-4` | Bootstrap 4 tables with table, filter-layout and locale selectors |
| `/bootstrap-5` | Bootstrap 5 tables with table, filter-layout and locale selectors |
| `/summaries` | Column footer rows with computed values (`footer()`) |
| `/polling` | Auto refresh via `setRefreshTime()` |
| `/deferred` | Loading placeholder (`setLoadingPlaceholderEnabled()`) |
| `/grouping` | Sorting defaults (`setDefaultSort()`) |
| `/row-classes` | Conditional row/cell styling (`setTrAttributes()` / `setTdAttributes()`) |
| `/empty-state` | Custom empty message (`setEmptyMessage()`) |
| `/relationships` | Aggregate columns: `CountColumn`, `SumColumn`, `AvgColumn` |
| `/relationship-types` | Parent and grandparent self-joins, nested addresses and `ArrayColumn` collections |
| `/test` | Scratch page for ad-hoc testing |

After editing Blade files run `php artisan view:clear`; after config/.env changes run `php artisan config:clear`.

[Support this project](https://www.buymeacoffee.com/rappasoft)
