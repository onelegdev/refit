---
title: Testing
description: Pest, Testbench, the fixture suite, and what skips without a licence.
order: 2
---

# Testing

```bash
composer test
```

That runs the four gates CI runs, in the same order: PHPStan, Pint, type
coverage, then Pest.

| Gate | Command | Bar |
|---|---|---|
| Static analysis | `composer analyse` | PHPStan level 7 over `src` and `config` |
| Formatting | `composer lint:check` | Pint, with the repository's `pint.json` |
| Type coverage | `composer test:types` | 100% |
| Tests | `composer test:unit` | Pest 4/5, in parallel |

## Suites

| Suite | What lives there |
|---|---|
| `tests/ArchTest.php` | Pest's PHP and security presets, no `dd()`/`env()`/`exit()`, strict types everywhere |
| `tests/Unit` | Pure machinery: the tag parser, the rewriter, the guard, the grouper |
| `tests/Feature` | Detection, plans, tasks and the command, against real starter kits |

Unit tests take inline snippets and assert on strings; nothing there touches a
filesystem. Feature tests work against fixtures, and the ones that mutate a
project work against a throwaway copy of one.

## Fixtures

The feature suite runs against real copies of every `laravel new` Livewire
variation:

```bash
composer starter-kits
```

They land in `tests/fixtures/starter-kits` and are gitignored — five checkouts of
a Laravel application is not something to commit. Any test needing one skips
itself when it is absent:

> Starter kit fixture [livewire-teams] is missing — run `composer starter-kits`.

A suite that has never downloaded them is green and largely hollow, so run this
before trusting a pass.

`tests/Pest.php` provides the helpers:

| Helper | What it gives you |
|---|---|
| `starterKits()` | The five variation names, for `->with()` |
| `requireFixture($kit)` | The fixture path, or a skip |
| `detectFixture($kit)` | A detected `Project` for a fixture, read-only |
| `copyFixture($kit)` | A throwaway copy in the temp directory, cleaned up at shutdown |
| `useKit($kit)` | A copy with `chisel.php` removed, set as the application's base path |

Anything that applies a plan must use `copyFixture()`. Applying against the
fixture itself corrupts it for every later test in the run.

## Testing a plan

Plans are pure, so most task behaviour can be asserted without applying anything:

```php
$project = detectFixture('livewire');
$plan = new Plan;

(new PositionToasts)->contribute($plan, $project, new Report);

expect($plan->describe())->toContain('  rewrite <flux:toast.group> -> <flux:toast.group position="top end">');
```

`Plan::describe()` is the same rendering the confirmation preview uses, so a
change to what the user is agreeing to shows up as a failing assertion.

When the outcome is what ends up on disk, apply against a copy:

```php
$root = copyFixture('livewire');
$project = (new ProjectDetector)->detect($root);
$report = new Report;

(new Applier)->apply($plan, $project, $report);

expect($project->exists('resources/views/partials'))->toBeFalse();
```

## Testing the command

Point the application at a throwaway kit and drive it with `--answers`, which is
what the flag exists for:

```php
useKit('livewire');

$this->artisan('refit', [
    '--force' => true,
    '--answers' => json_encode(['tasks' => ['remove-flux-pro-source']]),
])->assertSuccessful();
```

`--force` stands in for a clean git tree — a fixture copy is not a repository —
and `--answers` suppresses both the confirmation and the offer to remove refit.

## What skips, and why

Missing fixtures skip rather than fail. They are five Laravel applications
fetched from GitHub; making them mandatory would fail a first `composer test` for
reasons that have nothing to do with the change being made. The skip does not
hide a regression in refit's own logic — it hides whether that logic still fits
the kit, which is why a suite that has never downloaded them is not worth
trusting.

Flux Pro needs no such gate. The suite asserts the commands the Flux Pro
question plans rather than running them, so it never needs a licence.

## CI

The matrix is PHP 8.3 / 8.4 / 8.5 / 8.6 against Laravel 13 and Testbench 11,
each on `prefer-lowest` and `prefer-stable`.

Type coverage runs once, on PHP 8.6 / `prefer-stable`. It is a property of `src`
rather than of the resolved dependency versions, and it *must* run on
`prefer-stable`: `pest-plugin-type-coverage` analyses files in forked processes,
and its shared file cache is only lock-protected from v5.0.2 onwards. Older
versions let the forks interleave writes and corrupt the cache into a parse
error.
