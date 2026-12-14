<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Contracts;

use Onelegdev\Refit\Libraries\Vocabulary;
use Onelegdev\Refit\Project\LibraryInstall;
use Onelegdev\Refit\Refit;

/**
 * A UI component library refit can leave a project on.
 *
 * Refit only supports the Livewire starter kit, and the kit ships Flux — so the
 * source library is always Flux and a `Library` is always the *target*. Each
 * target owns its own translation from Flux, which is what keeps a third library
 * to one class rather than a matrix of pairs.
 *
 * Registered like tasks, through the {@see Refit} registry, so a package can add
 * its own without refit knowing anything about it.
 */
interface Library
{
    /**
     * Stable identifier, used by `--answers` and in tests.
     */
    public function key(): string;

    public function label(): string;

    /**
     * The one line shown under the list while this library is highlighted.
     *
     * The prompt draws it on the bottom edge of the box and truncates it to
     * the box's width, so it has to fit in about 59 characters.
     */
    public function hint(): string;

    /**
     * How this library spells its tags and icons.
     */
    public function vocabulary(): Vocabulary;

    /**
     * This library's footprint in a project, or null when it is not installed.
     */
    public function detect(string $root): ?LibraryInstall;
}
