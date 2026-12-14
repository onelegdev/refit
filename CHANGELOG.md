# Release Notes

## [Unreleased](https://github.com/onelegdev/refit/compare/v0.1.0...HEAD)

Refit now only reshapes the structure of the starter kit. It stays on Flux and
keeps the icons the kit ships, so a run asks three things: Flux Pro, layouts,
tasks.

### Removed

- The library question and Sheaf UI. A run no longer moves a project off Flux.
- The icon question. Refit no longer translates Heroicons to Lucide or Phosphor,
  and no longer bundles Lucide artwork or generates icon overrides. The tasks
  that write icons use Heroicons names, and the Lucide icons the kit vendors in
  `resources/views/flux/icon` are left as they are.
- `--answers` no longer reads `library` or `icons`. A payload that still has them
  runs as before, with the keys ignored.
- `Project::$target`, `Project::$icons`, `targeting()`, `withIcons()` and
  `targets()`, the `Library` contract, `Refit::library()` and the `libraries`
  key in `config/refit.php`. A published config that still lists `libraries`
  is harmless; the key is no longer read.

## [v0.1.0](https://github.com/onelegdev/refit/compare/v0.1.0...v0.1.0) - 2026-12-05

The first tagged release. Refit is a dev-only package that reshapes a freshly
installed Livewire + Flux starter kit: one interactive command detects the kit,
asks what you want, shows you the plan, and applies it.

    composer require --dev onelegdev/refit
    php artisan refit
    
### What it does

- **Icons** — a fresh kit speaks Heroicons *and* Lucide at once. Refit takes the
  project to one or the other, including the icons Flux renders from inside its
  own components.
- **Layouts** — the kit ships two app shells and three auth layouts and renders
  one of each. Refit asks which you want, points the layouts at it, and can
  delete the rest.
- **Fifteen tasks** — partials become components, auth views and loose
  components leave `pages/`, components get grouped into folders, the layout
  folders flatten, the toast stack moves corner, settings sections and bare
  buttons get icons, the app layouts open to guests, a dark mode switch and a
  profile image uploader get installed, developer logins appear on the login
  page, and the kit's own Flux overrides go. Only the tasks that fit the
  detected kit are offered.
- **Sheaf UI** — a run can leave Flux behind entirely and land on Sheaf.
- **Five starter kit variations** — `livewire`, `livewire-class-components`,
  `livewire-teams`, `livewire-workos` and `livewire-workos-teams`. The blank
  Livewire kit ships without Flux and without auth, so there is nothing to
  refit.

### Before you run it

Refit rewrites files in place, one way, once. It will not start unless
`install:features` has run and your git working tree is clean, and nothing
touches disk until you have seen the plan and agreed to it. Anything it cannot
do — an icon with no Lucide equivalent, an `@include` that passes data — is
reported with the file it is in rather than guessed at. When it finishes, it
offers to uninstall itself.

### Stability

This is `0.x`. The `Task` and `Action` contracts third-party tasks are written
against are the public surface from here on; everything else may still move
between minor versions.

Documentation lives in [`docs/`](https://github.com/onelegdev/refit/tree/v0.1.0/docs).
