<?php

declare(strict_types=1);

namespace Onelegdev\Refit;

use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Project\Project;

/**
 * The task registry.
 *
 * Packages register their own from a service provider:
 *
 *     Refit::task(new MyCustomTask);
 */
class Refit
{
    /**
     * @var list<Task>
     */
    private array $tasks = [];

    public function task(Task ...$tasks): static
    {
        foreach ($tasks as $task) {
            $this->tasks[] = $task;
        }

        return $this;
    }

    /**
     * @return list<Task>
     */
    public function tasks(): array
    {
        return $this->tasks;
    }

    /**
     * The tasks that make sense for a given project, grouped and ordered.
     *
     * @return list<Task>
     */
    public function tasksFor(Project $project): array
    {
        $applicable = array_values(array_filter(
            $this->tasks,
            static fn (Task $task): bool => $task->appliesTo($project),
        ));

        usort($applicable, static function (Task $a, Task $b): int {
            return [$a->group()->value, $a->label()] <=> [$b->group()->value, $b->label()];
        });

        return $applicable;
    }

    /**
     * @param  list<string>  $keys
     * @return list<Task>
     */
    public function resolve(array $keys): array
    {
        return array_values(array_filter(
            $this->tasks,
            static fn (Task $task): bool => in_array($task->key(), $keys, true),
        ));
    }

    /**
     * Applicable tasks as prompt options, keyed by task key.
     *
     * @return array<string, string>
     */
    public function options(Project $project): array
    {
        $options = [];

        foreach ($this->tasksFor($project) as $task) {
            $options[$task->key()] = sprintf(
                '[%s] %s',
                $task->group()->label(),
                $task->label(),
            );
        }

        return $options;
    }

    /**
     * The applicable tasks' hints, keyed by task key.
     *
     * The prompt resolves this against whichever task is highlighted, so the
     * hint arrives as the user moves rather than all at once on the label.
     *
     * @return array<string, string>
     */
    public function hints(Project $project): array
    {
        $hints = [];

        foreach ($this->tasksFor($project) as $task) {
            $hints[$task->key()] = $task->hint();
        }

        return $hints;
    }
}
