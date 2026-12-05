<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tests\Doubles;

use Onelegdev\Refit\Contracts\Asks;
use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Plan\Actions\WriteFile;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Plan\Stage;
use Onelegdev\Refit\Project\Project;
use Onelegdev\Refit\Questions\Answers;
use Onelegdev\Refit\Questions\Question;
use Onelegdev\Refit\Tasks\TaskGroup;

/**
 * A task with follow-up questions, standing in for one refit ships.
 *
 * This is what the suite points the command at to assert that a task's own
 * questions are put, answered and acted on, rather than one of the asking tasks
 * refit ships. It is deliberately the whole shape in miniature: one question
 * with two answers that lead to different writes, and one with a single answer,
 * which is never asked about.
 */
final class AsksHowToGreet implements Asks, Task
{
    public const string WHERE = 'resources/views/greeting.blade.php';

    public function __construct(
        private readonly Answers $answers = new Answers(['tone' => 'formal', 'where' => self::WHERE]),
    ) {}

    public function key(): string
    {
        return 'greeting';
    }

    public function group(): TaskGroup
    {
        return TaskGroup::Cleanup;
    }

    public function label(): string
    {
        return 'Write a greeting';
    }

    public function hint(): string
    {
        return 'Stands in for a task that asks something';
    }

    public function appliesTo(Project $project): bool
    {
        return ! $project->exists(self::WHERE);
    }

    /**
     * @return list<Question>
     */
    public function questions(Project $project): array
    {
        return [
            new Question(
                key: 'tone',
                label: 'How should the greeting read?',
                options: ['formal' => 'Formally', 'casual' => 'Casually'],
                hint: 'Either way it is one line.',
            ),
            new Question(
                key: 'where',
                label: 'Where should the greeting go?',
                options: [self::WHERE => 'Beside the views'],
            ),
        ];
    }

    public function answered(Answers $answers): Task
    {
        return new self($answers);
    }

    public function contribute(Plan $plan, Project $project, Report $report): void
    {
        $plan->add(Stage::Write, new WriteFile(
            $this->answers->get('where'),
            $this->answers->is('tone', 'casual') ? "Hey\n" : "Good day\n",
        ));
    }
}
