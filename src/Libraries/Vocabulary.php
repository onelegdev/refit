<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Libraries;

/**
 * How one UI library spells its component tags, names its icons, and asks for a
 * button nobody is meant to press first.
 *
 * Everything the Blade rewriters need to work on a library without knowing which
 * one they are looking at: Flux writes `<flux:icon.home />` and `icon-trailing`.
 */
final class Vocabulary
{
    /**
     * @param  string  $prefix  What every component tag starts with — `flux:`.
     * @param  string  $iconTag  The generic icon component's full tag name.
     * @param  string  $iconTagAttribute  The attribute {@see $iconTag} takes its name from.
     * @param  list<string>  $nameAttributes  Attributes that carry an icon name on any component.
     * @param  string  $quietVariant  What this library calls the button beside the one to press — Flux's `subtle`.
     * @param  string|null  $dottedIconTag  The dotted form's prefix (`flux:icon.`), or null when the library has no such form.
     * @param  string|null  $variantAttribute  The attribute holding an icon's own weight, or null.
     * @param  string|null  $iconVariantAttribute  The pass-through form of the same, or null.
     */
    public function __construct(
        public readonly string $prefix,
        public readonly string $iconTag,
        public readonly string $iconTagAttribute,
        public readonly array $nameAttributes,
        // There is no sensible default here, which is why it is asked for rather
        // than assumed: writing no variant at all draws an outline button in Flux.
        public readonly string $quietVariant,
        public readonly ?string $dottedIconTag = null,
        public readonly ?string $variantAttribute = null,
        public readonly ?string $iconVariantAttribute = null,
    ) {}

    /**
     * Every attribute worth parsing, before the per-tag rules are applied.
     *
     * @return list<string>
     */
    public function candidateAttributes(): array
    {
        return array_values(array_unique([...$this->nameAttributes, $this->iconTagAttribute]));
    }

    /**
     * Does this attribute name an icon, given the tag it sits on?
     *
     * The tag matters. Flux's icon component takes its name from `name`, but
     * treating `name` as an icon everywhere would rewrite the `name="email"` on
     * every `<flux:input>` in the kit.
     */
    public function namesAnIcon(string $tag, string $attribute): bool
    {
        if (in_array($attribute, $this->nameAttributes, true)) {
            return true;
        }

        return $tag === $this->iconTag && $attribute === $this->iconTagAttribute;
    }

    /**
     * The variant attributes that describe an icon's weight, if the library has any.
     *
     * @return list<string>
     */
    public function variantAttributes(): array
    {
        return array_values(array_filter(
            [$this->variantAttribute, $this->iconVariantAttribute],
            static fn (?string $name): bool => $name !== null,
        ));
    }
}
