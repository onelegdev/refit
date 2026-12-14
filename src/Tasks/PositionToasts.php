<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tasks;

use Onelegdev\Refit\Blade\TagRewriter;
use Onelegdev\Refit\Contracts\Asks;
use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Plan\Actions\AddAttribute;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Plan\Stage;
use Onelegdev\Refit\Project\Project;
use Onelegdev\Refit\Questions\Answers;
use Onelegdev\Refit\Questions\Question;

/**
 * Stack the toasts in a corner of your choosing.
 *
 * Every kit renders a bare `<flux:toast.group>` in each layout, which leaves the
 * stack in the `bottom right` Flux defaults to — the corner a cookie bar
 * or a mobile keyboard tends to occupy. Giving the container a `position` moves
 * it, and is the whole change: the container positions the toasts inside it.
 *
 * Which corner is asked rather than decided, because the project cannot answer
 * it. They are all equally true of it, and the layout is the only thing that
 * makes one better than another.
 *
 * The answer is a corner, not an attribute value, because the labels read as a
 * left and a right while Flux spells them `start` and `end` — which follow the
 * text direction, and are the better attribute to write. So each corner is
 * spelled in {@see SPELLINGS}.
 *
 * The bottom right is the one corner nobody is offered, because it is the one
 * every project already has. Leaving the task unpicked is how you keep it, and
 * that is a cheaper way of saying so than an attribute that changes nothing.
 *
 * A container that already carries a position is left alone, so a project that
 * has made its own choice keeps it — whichever corner was picked here.
 */
final class PositionToasts implements Asks, Task
{
    /**
     * The container the kit ships, which is what is on disk when this is asked.
     */
    private const string TAG = 'flux:toast.group';

    private const string ATTRIBUTE = 'position';

    /**
     * The corner a run that answers nothing lands on, and the first one offered.
     */
    private const string CORNER = 'top-right';

    /**
     * The corners on offer, and the line each is shown as.
     *
     * @var array<string, string>
     */
    private const array CORNERS = [
        'top-right' => 'Top right, opposite the sidebar',
        'top-center' => 'Top centre, like a banner',
        'top-left' => 'Top left, over the sidebar header',
        'bottom-center' => 'Bottom centre',
        'bottom-left' => 'Bottom left, over the sidebar footer',
    ];

    /**
     * How Flux spells each corner.
     *
     * @var array<string, string>
     */
    private const array SPELLINGS = [
        'top-right' => 'top end',
        'top-center' => 'top center',
        'top-left' => 'top start',
        'bottom-center' => 'bottom center',
        'bottom-left' => 'bottom start',
    ];

    public function __construct(
        private readonly string $corner = self::CORNER,
        private readonly TagRewriter $rewriter = new TagRewriter,
    ) {}

    public function key(): string
    {
        return 'position-toasts';
    }

    public function group(): TaskGroup
    {
        return TaskGroup::Appearance;
    }

    public function label(): string
    {
        return 'Move the toast stack to another corner';
    }

    public function hint(): string
    {
        return 'You pick the corner; every layout follows';
    }

    public function appliesTo(Project $project): bool
    {
        foreach ($project->blades() as $path) {
            $source = $project->get($path);

            if (! str_contains($source, '<'.self::TAG)) {
                continue;
            }

            if ($this->reposition($source) !== $source) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<Question>
     */
    public function questions(Project $project): array
    {
        return [new Question(
            key: 'corner',
            label: 'Which corner should the toasts stack in?',
            options: self::CORNERS,
            hint: 'They cover whatever is under them, and the bottom right is where they are now.',
        )];
    }

    public function answered(Answers $answers): Task
    {
        return new self($answers->get('corner'), $this->rewriter);
    }

    public function contribute(Plan $plan, Project $project, Report $report): void
    {
        $plan->add(Stage::Reconcile, new AddAttribute(
            self::TAG,
            self::ATTRIBUTE,
            self::SPELLINGS[$this->corner] ?? self::SPELLINGS[self::CORNER],
            $this->rewriter,
        ));
    }

    /**
     * The rewrite this task would make, used to decide whether it has one to make.
     *
     * Only the comparison matters, so the value is the neutral corner rather
     * than anything a library would read: every corner adds the same missing
     * attribute to the same container, so this answers the same way whichever
     * one the question lands on.
     */
    private function reposition(string $source): string
    {
        return $this->rewriter->addAttribute($source, self::TAG, self::ATTRIBUTE, self::CORNER);
    }
}
