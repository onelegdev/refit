---
title: Refit
description: One-time scaffolding for Laravel's Livewire starter kit.
order: 1
---

# Refit

Refit is a dev-only Laravel package that customises a freshly installed Livewire
starter kit. One interactive command — `php artisan refit` — picks the layouts
and a list of structural tasks, shows you exactly what it intends to change, and
applies it.

```bash
composer require --dev onelegdev/refit
php artisan refit
```

> [!IMPORTANT]
> Refit is one-time scaffolding. It rewrites files in place, the changes are
> one-way and not idempotent, and it offers to remove itself when it is done.

## What it does

- **Settles the layouts.** The kit ships two app shells and three auth layouts
  and renders one of each. Refit asks which you want, and can delete the rest.
  See [Layouts](/docs/using-refit/guide/layouts).
- **Runs structural tasks.** Partials become components, loose components get
  sorted into folders, the layouts nothing renders go. Only tasks that fit the
  kit it detected are offered. See [Tasks](/docs/using-refit/guide/tasks).
- **Shows you the plan first.** Nothing touches disk until you have read the
  list of changes and agreed to it. See
  [The refit command](/docs/using-refit/guide/the-refit-command).
- **Reports what it could not do.** A label it has no icon for or an `@include`
  that passes data is named, with the file it is in, never silently guessed at.
  See [Troubleshooting](/docs/using-refit/reference/troubleshooting).

## Where to go next

- New here? Start with [Getting started](/docs/getting-started).
- Want to change what the tasks do, or add your own?
  [Configuration](/docs/using-refit/reference/configuration) and
  [Writing your own task](/docs/using-refit/guide/custom-tasks).
- Working _on_ refit rather than with it? The
  [Development](/docs/development) section covers the architecture, the Blade
  rewriting, and the test suite.

## Requirements

|             | Version                                                                                               |
| ----------- | ----------------------------------------------------------------------------------------------------- |
| PHP         | 8.3, 8.4, 8.5 or 8.6                                                                                  |
| Laravel     | 13                                                                                                    |
| Starter kit | Livewire + Flux, any `laravel new` variation — see [Supported starter kits](/docs/using-refit/reference/starter-kits) |
