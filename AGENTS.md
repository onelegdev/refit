# Refit

This repository is a Laravel package. Keep the package focused, idiomatic, and easy for Laravel developers to install, test, and maintain.

Refit is in `0.x`. The shipped `Task` and `Action` contracts are what third-party tasks are written against, so treat them as the public surface; the rest of the internals may still move between minor versions.

`onelegdev/refit` is a dev-only Laravel package (PHP 8.3+, Laravel 13) that customises a freshly installed Livewire + Flux starter kit. A single interactive command, `php artisan refit`, asks whether to add Flux Pro, which layouts to render, and which structural tasks to run, shows the plan, and applies it. It reshapes the kit around Flux and the icons it already draws; it does not change the component library or the icon set.

It is one-time scaffolding: it rewrites files in place, the changes are one-way and not idempotent, and the command offers to uninstall itself when it finishes.

## Package Conventions

- Use Laravel-native package APIs and the existing service provider shape before adding abstractions.
- Keep package names, namespaces, Composer metadata, publish tags, documentation, and examples aligned with `onelegdev/refit`.
- Add only the files and dependencies needed for the package behavior being implemented.
- Prefer explicit Laravel package code over helper abstractions unless the extension point is real.
- Keep tests focused on observable package behavior through public APIs, service provider wiring, commands, routes, published resources, and documentation promises.

## Documentation

The README is a short introduction only. Everything else lives in `docs/`, as Laradocs-flavoured markdown with YAML front-matter. The folder tree is the navigation — `docs/using-refit/{guide,reference}` for people using refit, `docs/development/{contributing,internals}` for people working on it, and `_index.md` as each section's landing page. Nothing uses `group:`; add a folder rather than a front-matter group. Cross-links use site-absolute paths (`/docs/using-refit/guide/tasks`).

Laradocs is a dev dependency and the workbench provider points it at this repository's `docs/`, so `composer serve` renders the documentation at `/docs`. `docs/` is `export-ignore`d, so it stays out of the Composer dist. When behavior changes, update the page that promises it rather than growing the README back.

## Quick Commands

- Full validation: `composer test`
- Formatting check: `composer lint:check`
- Static analysis: `composer analyse`
- Pest tests: `composer test:unit`
- Workbench build: `composer build`
- Workbench server: `composer serve`
- Starter kit fixtures: `composer starter-kits` (downloads every `laravel new` Livewire variation to `tests/fixtures/starter-kits`, gitignored)
- Starter kit playgrounds: `composer starter-kits:install` (drives the real `laravel new` once per variation and installs the applications as `refit-<variation>` in the directory above this checkout, each with this checkout wired in as a symlinked Composer path repository, so `php artisan refit` there runs the working copy; takes `-- --only=a,b`, `--dest=path`, `--force`, `--no-link`, `--no-node`). The fixtures are repository sources with no vendor directory; these are applications that boot.
- Never name `composer.fluxui.dev` in the root `composer.json` — not as a `require`, not even as a bare `repositories` entry. Composer loads every composer-type repository's `packages.json` before resolving, so an unauthenticated 401 there fails the entire install and contributors lose Pest and PHPStan too.

## Local Skills

- `package-scaffold`: use when adding package capabilities or wiring them through the service provider, including commands, migrations, routes, config, views, translations, assets, middleware, publish tags, workbench files, and console-only behavior.
- `package-testing`: use when adding or changing package tests with Pest 4/5 and Orchestra Testbench.
- `package-release`: use when preparing changelog, release notes, tags, or GitHub release workflow changes.
- `package-compatibility`: use when reviewing code, dependencies, or CI against the PHP and Laravel support matrix.
