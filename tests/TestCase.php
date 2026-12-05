<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tests;

use Onelegdev\Refit\RefitServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            RefitServiceProvider::class,
        ];
    }
}
