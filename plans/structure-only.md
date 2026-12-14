# Refit ändrar bara struktur — ta bort byte av UI-bibliotek och ikoner

Skriven 2026-12-14 på grenen `split`.

## Mål

Refit ska bara omforma strukturen i Livewire + Flux-startkitet. Det ska inte
längre flytta projektet till ett annat UI-bibliotek (Sheaf), och det ska inte
längre byta ikonuppsättning (Heroicons / Lucide / Phosphor).

**Det här blir kvar:**

- Alla 15 tasks i `config/refit.php`, med samma nycklar.
- Flux Pro-frågan (`Pro`, `askPro()`, `--answers` `flux-pro`).
- Layoutvalet (`LayoutChoice`, `askLayouts()`, `--answers` `layouts`).
- Kontrakten `Task` och `Action` (det publika API:et), `Asks`, `Question`/`Answers`.

**Det här försvinner:**

- Biblioteksfrågan (`askLibrary()`, `--answers` `library`) och allt som hör till Sheaf.
- Ikonfrågan (`askIcons()`, `--answers` `icons`), `IconStrategy`, Lucide-bundlen,
  Flux-internals-manifestet och verktygen som underhåller dem.
- `Library`-abstraktionen, eftersom Flux blir det enda biblioteket och inte
  längre är något man väljer.

Efter ändringen är ett körningsflöde: detektera → Flux Pro? → layouter → tasks →
plan → bekräfta → applicera.

## Hur tasken beter sig efteråt

De task som skriver ikoner (`DarkModeSwitch`, `IconButtons`, `IconSettings`,
`OpenLayoutsToGuests`) har idag en `match` på `IconStrategy`. Efteråt gäller
alltid dagens `Keep`-gren: Heroicon-namnen skrivs rakt av, och de fyra
Lucide-ikoner kitet redan vendrar i `resources/views/flux/icon` lämnas orörda.
Ingen task genererar längre egna Lucide-overrides, så `OverrideGenerator`,
`IconMap` och `$generator`-beroendet i konstruktorerna går bort.

De task som har en Sheaf-gren (`LoginLinks`, `PositionToasts`, `IconButtons`,
`DarkModeSwitch`, `RemoveFluxOverrides`, `RemoveFluxProSource`) behåller bara
Flux-grenen. `appliesTo()` som idag frågar `$project->targets(FluxLibrary::KEY)`
blir sant per definition och villkoret stryks.

`RemoveFluxOverrides` behåller sitt beteende: den raderar overrides utom
`icon/`. Hinten och docblocket som pratar om "ikonfrågan" skrivs om.

## Faser

Varje fas är en egen commit (eller PR) och ska vara grön på `composer test`
innan nästa börjar. Ordningen är vald så att Sheaf går först: då försvinner
Phosphor-fallet, och ikonfasen behöver bara hantera Flux.

### Fas 1 — Ta bort Sheaf och biblioteksfrågan

Kod:

- Radera `src/Libraries/SheafLibrary.php` och hela `src/Libraries/Sheaf/`
  (`ComponentMap`, `Components`, `LayoutStubs`).
- Radera `stubs/sheaf/` och `stubs/dark-mode-switch/dropdown.sheaf.blade.php.stub`.
- Radera `resources/sheaf/components.json` och `bin/scan-sheaf-components.php`.
- Radera actions som bara Sheaf-migreringen använder:
  `AddressModalDispatches`, `ApplyThemeBeforePaint`, `BindModalState`,
  `CarryOtpValue`, `FollowSidebarCollapse`, `JoinDropdownPlacement`,
  `MapComponentTags`, `MergeBrandVariants`, `OrderThemeImport`,
  `PlaceDropdownChildren`, `PreserveTextAlignment`, `PromoteContentsToLabel`,
  `RaiseSidebarDropdowns`, `RebindAppearanceToTheme`, `RestoreButtonRow`,
  `RestructureBrandLogo`, `RestructureCallouts`, `RestructureOverlays`,
  `ScopeCollapseToSidebar`, `ShadeSubtleSeparators`, `ShapeBadgePills`,
  `SizeModalPanels`, `SizeNavItemIcons`, `SizeOutlineButtonIcons`,
  `UnwrapElement`, `WireSheafRuntimes`, `WrapControlsInFields`, `YieldIconColour`.
- `MuteSecondaryText` och `ShapeSegmentedGroups` används också av
  `Appearance/SwitchControls`. Kontrollera om det bara är Sheaf-grenen där; i så
  fall raderas de, annars flyttas konstanten som Flux-grenen läser in i
  `SwitchControls`.
- Radera Flux-avvecklingen som bara körs när man lämnar Flux:
  `src/Libraries/Flux/Teardown.php` och `RemoveBladeDirectives`.
- `RefitCommand`: ta bort `askLibrary()`, `libraryPreflight()` och `leaving()`,
  och anropet till `planMigration()`/`planTeardown()` i `build()`.
- Rensa Sheaf-grenarna i `LoginLinks`, `PositionToasts`, `IconButtons`,
  `DarkModeSwitch`, `LayoutChoice` (rad ~189), `Pro`, `ThemeRuntime`,
  `SwitchControls`, `SwitchComponent`.
- `config/refit.php`: ta bort `SheafLibrary` ur `libraries`.
- `composer.json`: ta bort `sheaf:run`/`sheaf:check`; `bin/check-resources.php`
  tappar Sheaf-kontrollen.
- `.github/workflows/tests.yml`: ta bort jobbet `sheaf-components`.

Tester:

- Radera `tests/Feature/Sheaf*Test.php` (fem filer), `tests/Unit/ComponentMapTest.php`
  och unit-testerna för de raderade actions.
- Rensa Sheaf-fall i `TasksTest`, `RefitCommandTest`, `LayoutChoiceTest`,
  `FluxProTest`, `SwitchComponentTest`, `RewriteToastCallsTest`, `FluxTeardownTest`
  (den sistnämnda raderas helt), samt hjälparna i `tests/Pest.php`.

### Fas 2 — Ta bort ikonfrågan

Kod:

- Radera hela `src/Icons/` (`IconStrategy`, `IconMap`, `IconScanner`).
- Radera `src/Libraries/Flux/IconPlanner.php`, `OverrideGenerator.php`,
  `OwnedIcons.php`, `Internals.php` och `stubs/flux-icon.blade.php.stub`.
- Radera actions `SwitchIconSet`, `RewriteIconNames`, `DropSolidIconVariant`.
- Radera `resources/icons/lucide/` (51 filer), `resources/flux/internal-icons.json`,
  `bin/download-icons.php` och `bin/scan-flux-internals.php`.
- Radera `.flux-pro/` — den finns bara för att `flux:run` ska kunna läsa Pro-ikonernas
  namn. `Pro` (att lägga till Flux Pro i användarens projekt) rör den inte.
- `RefitCommand`: ta bort `askIcons()`, `withIcons()` och `planIcons()` i `build()`.
- De fyra ikon-tasken: ta bort `IconStrategy`-`match`, `lucide()`, `phosphor()`,
  override-genereringen och `OverrideGenerator`-parametern.
- `Overrides`: behåll `ROOT`, `ICONS` och `files()` (används av
  `RemoveFluxOverrides`); `icon()` försvinner om inget annat använder den.
- `composer.json`: ta bort `icons:*` och `flux:*`. Med alla tre drift-kontroller
  borta försvinner `bin/check-resources.php` och `refit:check`; `refit:refresh`
  blir bara `starter-kits` (eller tas bort).
- `.github/workflows/tests.yml`: ta bort jobben för Lucide-bundlen och Flux-internals.
- `.gitattributes`: ta bort `export-ignore`-rader för det som raderats.

Tester: radera `IconPlannerTest`, `IconsTest`, `SwitchIconSetTest`; rensa
Lucide-fall i `TasksTest` och `RefitCommandTest`.

### Fas 3 — Plocka bort abstraktionerna som blev över

Det här är städning utan beteendeändring. Den bryter mot tredjeparts-tasks som
läser `$project->target` eller `$project->icons`, men paketet är 0.x och har
inga stabilitetslöften att hålla (se Beslut).

- Radera `Contracts/Library.php`, registret i `Refit` (`library()`, `libraries()`,
  `resolveLibrary()`, `libraryOptions()`, `libraryHints()`), `Facades\Refit`-docblocket
  för dem och `libraries`-nyckeln i `config/refit.php` och service providern.
- `Project`: ta bort `target`, `icons`, `targeting()`, `withIcons()`, `targets()`.
  Behåll `libraries`/`LibraryInstall`, eftersom `Pro` och sammanfattningen läser
  Flux-versionen och `pro`-flaggan.
- `FluxLibrary`: kvar blir `KEY`, `detect()` och `vocabulary()`. Flytta
  detekteringen till `ProjectDetector` och låt `Vocabulary` bli en ren
  Flux-konstant (t.ex. `Vocabulary::flux()`), eller inlina de få fält tasken läser.
  Välj det som ger minst diff när fas 1–2 är klara.
- `ThemeRuntime::for()` behöver ingen parameter längre.
- `ArchTest`: uppdatera om den nämner `Libraries`/`Icons`.

### Fas 4 — Dokumentation, CLAUDE.md och CHANGELOG

- Radera `docs/using-refit/guide/libraries.md`, `docs/using-refit/guide/icons.md`,
  `docs/development/internals/component-mapping.md`,
  `docs/development/internals/icon-pipeline.md`.
- Skriv om sidorna som lovar beteendet: `the-refit-command.md` (frågornas ordning,
  `--answers`-nycklar), `configuration.md` (ingen `libraries`), `tasks.md`,
  `layouts.md`, `custom-tasks.md`, `architecture.md`, `blade-rewriting.md`,
  `troubleshooting.md`, `starter-kits.md`, `getting-started.md`, `setup.md`,
  `testing.md`, och README.
- `CLAUDE.md`: första stycket ("picks an icon set") och Quick Commands
  (`icons:*`, `flux:*`, `refit:check`, `refit:refresh`, `.flux-pro`-varningen).
- `CHANGELOG.md` under Unreleased: biblioteks- och ikonfrågan borttagna,
  `--answers` läser inte längre `library` och `icons`, `Project::$target`/`$icons`
  och `Library`-kontraktet borta.

## Beslut

1. **Ingen bakåtkompatibilitet.** Bara 0.1 är publicerad och paketet är inte
   stabilt, så gamla `--answers`-nycklar (`library`, `icons`) får ingen särskild
   hantering — kommandot läser dem helt enkelt inte längre. Samma sak gäller
   `Project::$target`/`$icons` och `Library`-kontraktet: de tas bort utan
   avvecklingsperiod. CHANGELOG nämner borttagningen, inget mer.
2. **Fas 3 görs direkt**, i samma omgång som fas 1–2. Ingen anledning att vänta:
   `Library`-kontraktet ska inte ligga kvar med en enda implementation.

## Verifiering

- `composer test` (lint, PHPStan, Pest) efter varje fas.
- `composer starter-kits:install` och en körning av `php artisan refit` i varje
  `refit-<variation>`-playground med alla tasks valda, Flux Pro av/på och båda
  layouterna, för att se att Flux-vägen ger samma resultat som före ändringen.
  Jämför med en körning från `main` med `library=flux`, `icons=keep` — diffen
  mellan dem ska vara tom.
