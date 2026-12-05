<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Onelegdev\Refit\Refit
 */
class Refit extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Onelegdev\Refit\Refit::class;
    }
}
