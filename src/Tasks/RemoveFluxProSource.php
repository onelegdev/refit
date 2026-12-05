<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tasks;

use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Libraries\FluxLibrary;
use Onelegdev\Refit\Plan\Actions\RemoveLinesContaining;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Plan\Stage;
use Onelegdev\Refit\Project\Project;

/**
 * Drop the Flux Pro `@source` line from the stylesheet.
 *
 * Every variant ships `@source '../../vendor/livewire/flux-pro/stubs/**\/*.blade.php'`
 * on line 6 of `resources/css/app.css`, pointing at a directory that only exists
 * with a Flux Pro licence. Offered only when Flux Pro is absent, so an upgrade
 * later is never quietly broken.
 */
final class RemoveFluxProSource implements Task
{
    private const string STYLESHEET = 'resources/css/app.css';

    private const string NEEDLE = 'flux-pro';

    public function key(): string
    {
        return 'remove-flux-pro-source';
    }

    public function group(): TaskGroup
    {
        return TaskGroup::Cleanup;
    }

    public function label(): string
    {
        return 'Remove the Flux Pro @source line from app.css';
    }

    public function hint(): string
    {
        return 'Tailwind is scanning a path that is not there';
    }

    public function appliesTo(Project $project): bool
    {
        // Only worth offering to a project staying on Flux. One that is leaving
        // takes both @source lines out in Flux's teardown, and offering to remove
        // half of something you are about to remove entirely is just confusing.
        return $project->targets(FluxLibrary::KEY)
            && $project->library(FluxLibrary::KEY)?->pro !== true
            && $project->exists(self::STYLESHEET)
            && str_contains($project->get(self::STYLESHEET), self::NEEDLE);
    }

    public function contribute(Plan $plan, Project $project, Report $report): void
    {
        $plan->add(Stage::Write, new RemoveLinesContaining(
            self::STYLESHEET,
            self::NEEDLE,
            'edit   '.self::STYLESHEET.' — drop the Flux Pro @source line',
        ));
    }
}
