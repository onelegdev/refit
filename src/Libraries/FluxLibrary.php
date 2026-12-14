<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Libraries;

use Onelegdev\Refit\Contracts\Library;
use Onelegdev\Refit\Icons\IconScanner;
use Onelegdev\Refit\Icons\IconStrategy;
use Onelegdev\Refit\Libraries\Flux\IconPlanner;
use Onelegdev\Refit\Libraries\Flux\OverrideGenerator;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Project\LibraryInstall;
use Onelegdev\Refit\Project\Project;
use Onelegdev\Refit\Support\Composer;

/**
 * Flux — what the Livewire starter kit ships, and the library refit leaves it on.
 *
 * The icon work is where Flux earns a class of its own. It resolves an icon by
 * bare name and lets a Blade file at `resources/views/flux/icon/{name}.blade.php`
 * take precedence.
 */
final class FluxLibrary implements Library
{
    public const string KEY = 'flux';

    public const string PACKAGE = 'livewire/flux';

    public const string PRO_PACKAGE = 'livewire/flux-pro';

    public function key(): string
    {
        return self::KEY;
    }

    public function label(): string
    {
        return 'Flux — keep the library the kit ships';
    }

    public function hint(): string
    {
        return 'Changes no components. The icon question still applies.';
    }

    public function vocabulary(): Vocabulary
    {
        return new Vocabulary(
            prefix: 'flux:',
            iconTag: 'flux:icon',
            iconTagAttribute: 'name',
            // `icon:variant` is deliberately absent — it takes an appearance
            // keyword such as `outline`, not a name, and translating it would
            // corrupt the tag.
            nameAttributes: ['icon', 'icon-leading', 'icon-trailing', 'icon:leading', 'icon:trailing'],
            // Flux's own quiet button. `ghost` is the one beside it on the scale
            // and is not this: it keeps a hover surface, which reads as a control
            // waiting to be used rather than the lesser of two choices.
            quietVariant: 'subtle',
            // The kit writes all three forms: `<flux:icon.key />`, `icon="key"`,
            // and `<flux:icon name="key" />`.
            dottedIconTag: 'flux:icon.',
            variantAttribute: 'variant',
            iconVariantAttribute: 'icon:variant',
        );
    }

    /**
     * Flux Pro is never in composer.json — it is a private repository the user
     * adds themselves — so the lock file is the honest signal.
     */
    public function detect(string $root): ?LibraryInstall
    {
        $composer = new Composer($root);

        if (! $composer->has(self::PACKAGE)) {
            return null;
        }

        return new LibraryInstall(
            key: self::KEY,
            pro: $composer->has(self::PRO_PACKAGE),
        );
    }

    public function iconStrategies(): array
    {
        return [IconStrategy::Keep, IconStrategy::Heroicons, IconStrategy::Lucide];
    }

    public function planIcons(Plan $plan, Project $project, IconStrategy $strategy, Report $report): void
    {
        $vocabulary = $this->vocabulary();

        (new IconPlanner($vocabulary, new IconScanner($vocabulary), new OverrideGenerator))
            ->contribute($plan, $project, $strategy, $report);
    }
}
