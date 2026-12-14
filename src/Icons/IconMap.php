<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Icons;

use Onelegdev\Refit\Libraries\Flux\OwnedIcons;
use Onelegdev\Refit\Libraries\Vocabulary;

/**
 * Curated translations between the icon sets the starter kit uses.
 *
 * These are semantic, not mechanical: Heroicons' `arrow-right-start-on-rectangle`
 * is Lucide's `log-out`, and `magnifying-glass` is `search`. The set covers every
 * name the five starter kit variants reference, the ones Flux's own stubs render,
 * and the handful refit writes itself — the sign-in arrow a guest's way in wears
 * is in the kit nowhere, and is here because refit puts it there. Anything
 * outside the set is reported rather than guessed at.
 *
 * Set to set only. Which attribute carries a name, and which names a library
 * draws itself, are facts about a library rather than about an icon set — those
 * live in {@see Vocabulary} and
 * {@see OwnedIcons}.
 */
final class IconMap
{
    /**
     * @var array<string, string>
     */
    public const array HEROICONS_TO_LUCIDE = [
        'arrow-path' => 'refresh-cw',
        // Heroicons draws the arrow going into the rectangle for signing in and
        // out of it for signing out; Lucide says which is which in the name.
        'arrow-right-end-on-rectangle' => 'log-in',
        'arrow-right-start-on-rectangle' => 'log-out',
        'bars-2' => 'menu',
        'calendar' => 'calendar',
        'check' => 'check',
        'chevron-down' => 'chevron-down',
        'chevron-left' => 'chevron-left',
        'chevron-right' => 'chevron-right',
        'chevron-up' => 'chevron-up',
        'chevron-up-down' => 'chevrons-up-down',
        'clipboard-document' => 'clipboard',
        'clipboard-document-check' => 'clipboard-check',
        'clock' => 'clock',
        'cloud-arrow-up' => 'cloud-upload',
        'cog' => 'settings',
        'computer-desktop' => 'monitor',
        // Heroicons' plain page, so Lucide's plain `file` rather than `file-text`.
        'document' => 'file',
        'document-duplicate' => 'copy',
        'envelope' => 'mail',
        'exclamation-triangle' => 'triangle-exclamation-point',
        'eye' => 'eye',
        // Lucide files the eyedropper under the tool's name.
        'eye-dropper' => 'pipette',
        'eye-slash' => 'eye-off',
        'finger-print' => 'fingerprint-pattern',
        'globe-alt' => 'globe',
        'home' => 'house',
        'information-circle' => 'info',
        'key' => 'key-round',
        'lock-closed' => 'lock',
        'magnifying-glass' => 'search',
        'minus' => 'minus',
        'moon' => 'moon',
        'plus' => 'plus',
        'qr-code' => 'qr-code',
        'shield-check' => 'shield-check',
        'slash' => 'slash',
        'sun' => 'sun',
        // Lucide draws no single swatch; the book of them is where it keeps the
        // colours.
        'swatch' => 'swatch-book',
        'trash' => 'trash',
        'user' => 'user',
        'user-plus' => 'user-plus',
        'users' => 'users',
        'x-circle' => 'circle-x',
        'x-mark' => 'x',
    ];

    /**
     * The reverse direction only needs to cover the Lucide icons the kit vendors
     * in, since everything else is already a Heroicon.
     *
     * @var array<string, string>
     */
    public const array LUCIDE_TO_HEROICONS = [
        'book-open-text' => 'book-open',
        'chevrons-up-down' => 'chevron-up-down',
        'folder-git-2' => 'folder',
        'layout-grid' => 'squares-2x2',
    ];

    public static function toLucide(string $heroicon): ?string
    {
        return self::HEROICONS_TO_LUCIDE[$heroicon] ?? null;
    }

    public static function toHeroicons(string $lucide): ?string
    {
        return self::LUCIDE_TO_HEROICONS[$lucide] ?? null;
    }

    /**
     * Names that are spelled the same in both sets need no rewrite, only an
     * override file.
     */
    public static function isSharedName(string $name): bool
    {
        return (self::HEROICONS_TO_LUCIDE[$name] ?? null) === $name;
    }
}
