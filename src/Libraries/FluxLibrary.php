<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Libraries;

/**
 * Flux — what the Livewire starter kit ships, and the only library refit works on.
 *
 * Its Composer packages, and how it spells its tags and icons.
 */
final class FluxLibrary
{
    public const string KEY = 'flux';

    public const string PACKAGE = 'livewire/flux';

    public const string PRO_PACKAGE = 'livewire/flux-pro';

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
}
