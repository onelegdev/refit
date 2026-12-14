<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Appearance;

use Onelegdev\Refit\Libraries\FluxLibrary;
use Onelegdev\Refit\Libraries\Vocabulary;

/**
 * The Flux components a dark mode switch is given its parts from.
 *
 * A switch is a switch, a button is a button and three segments are a radio
 * group, and Flux ships all three. So the shapes are written out of Flux rather
 * than hand-rolled out of utilities: the control picks up the accent colour, the
 * focus ring, the hover and the sizing the rest of the application already has,
 * and a project that restyles its buttons restyles this one with them.
 *
 * Only the pieces Flux does not have are written by hand — the row a switch sits
 * in between its two icons, and the spans that swap one icon for another.
 */
final class SwitchControls
{
    /**
     * Flux's names for the components a shape is built from.
     */
    private const string SWITCH = 'flux:switch';

    private const string BUTTON = 'flux:button';

    private const string RADIO_GROUP = 'flux:radio.group';

    private const string RADIO = 'flux:radio';

    private const string DROPDOWN = 'flux:dropdown';

    private const string MENU = 'flux:menu';

    private const string MENU_GROUP = 'flux:menu.radio.group';

    private const string MENU_RADIO = 'flux:menu.radio';

    private const string MENU_ITEM = 'flux:menu.item';

    /**
     * What Flux calls a segmented group, and the size that fits a row of chrome.
     *
     * `sm` trims the segment padding from `px-4` to `px-3`, which is what keeps
     * three icon-only segments from being wider than the user menu under them.
     */
    private const string SEGMENTED = 'variant="segmented" size="sm"';

    /**
     * Flux's prop for a button with no text in it.
     *
     * A Flux button squares itself when its slot is empty, which these are not:
     * the icon is in the slot rather than in the `icon` prop, because which icon
     * a shape shows is decided by `.dark` on the document and a prop cannot be
     * two names at once. So the shape says it out loud.
     */
    private const string SQUARE = ' square';

    public function __construct(private readonly Vocabulary $vocabulary) {}

    /**
     * The controls, spelled in the given vocabulary or Flux's own.
     */
    public static function for(?Vocabulary $vocabulary = null): self
    {
        return new self($vocabulary ?? (new FluxLibrary)->vocabulary());
    }

    public function switch(): string
    {
        return self::SWITCH;
    }

    public function button(): string
    {
        return self::BUTTON;
    }

    public function radioGroup(): string
    {
        return self::RADIO_GROUP;
    }

    public function radio(): string
    {
        return self::RADIO;
    }

    /**
     * The button beside the one to press — Flux's `subtle`.
     *
     * A dark mode switch is chrome rather than an action, so it is drawn the way
     * the library draws a button nobody is meant to press first.
     */
    public function dropdown(): string
    {
        return self::DROPDOWN;
    }

    public function menu(): string
    {
        return self::MENU;
    }

    public function menuGroup(): string
    {
        return self::MENU_GROUP;
    }

    /**
     * A menu row that holds one of several values — Flux's, where a menu can.
     */
    public function menuRadio(): string
    {
        return self::MENU_RADIO;
    }

    public function menuItem(): string
    {
        return self::MENU_ITEM;
    }

    public function quiet(): string
    {
        return $this->vocabulary->quietVariant;
    }

    /**
     * What a square, text-free button needs said, with the space in front of it.
     */
    public function square(): string
    {
        return self::SQUARE;
    }

    /**
     * Everything a group of segments needs said.
     */
    public function segmented(): string
    {
        return self::SEGMENTED;
    }

    /**
     * One icon, as this library writes an icon.
     *
     * Read off the vocabulary, which is the same thing every icon rewrite in
     * refit reads.
     */
    public function icon(string $name, string $classes = ''): string
    {
        $class = $classes === '' ? '' : ' class="'.$classes.'"';

        if ($this->vocabulary->dottedIconTag === null) {
            return sprintf(
                '<%s %s="%s"%s />',
                $this->vocabulary->iconTag,
                $this->vocabulary->iconTagAttribute,
                $name,
                $class,
            );
        }

        return sprintf('<%s%s%s />', $this->vocabulary->dottedIconTag, $name, $class);
    }
}
