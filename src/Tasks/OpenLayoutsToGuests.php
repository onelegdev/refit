<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tasks;

use Onelegdev\Refit\Contracts\Asks;
use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Libraries\FluxLibrary;
use Onelegdev\Refit\Libraries\Vocabulary;
use Onelegdev\Refit\Plan\Actions\GuardSignedInChrome;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Plan\Stage;
use Onelegdev\Refit\Project\Feature;
use Onelegdev\Refit\Project\Project;
use Onelegdev\Refit\Questions\Answers;
use Onelegdev\Refit\Questions\Question;

/**
 * Let the application layouts render whether or not anybody is signed in.
 *
 * The kit draws its shell for one kind of visitor. `layouts/app/sidebar.blade.php`
 * reads `auth()->user()->name` where the profile goes, `auth()->user()->initials()`
 * in the mobile header, and posts to `route('logout')` from the menu — none of it
 * asking first. So the layout every signed-in page names cannot be used by a page
 * that is open to everybody: point a marketing page, a pricing page or a public
 * share link at `<x-layouts::app>` and the view fails on a null user rather than
 * rendering without one.
 *
 * That is a structural decision rather than a missing feature, and it is the one
 * this task reverses. The signed-in chrome goes behind `@auth`, the way in the
 * kit still has to offer takes the user menu's place for a guest, and both
 * states render the same shell:
 *
 *     @auth
 *         <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
 *
 *     @else
 *         <div class="hidden lg:flex items-center gap-2">
 *             <flux:button :href="route('login')" variant="subtle" class="flex-1">{{ __('Log in') }}</flux:button>
 *             <flux:button :href="route('register')" variant="primary" class="flex-1">{{ __('Register') }}</flux:button>
 *         </div>
 *
 *     @endauth
 *
 * What counts as signed-in chrome is read out of the markup rather than listed
 * anywhere, which is what lets one task cover five kits and two libraries — and a
 * sixth kit refit has never seen. {@see GuardSignedInChrome} is where that
 * reading happens.
 *
 * What the ways in show is asked rather than decided, because the project cannot
 * answer it — but only the half of it this task owns: a button with words on it,
 * or an icon standing in for them. Whether the words get an icon beside them is
 * every button's question rather than these two's, so it is left to
 * {@see IconButtons}, which sweeps after this task and reads a way in made of
 * words the way it reads the kit's own buttons. Run both and the pair ends up
 * icon-and-label, the way the kit's menu items read; run this one alone and a
 * guest gets the words.
 *
 * The icons themselves are not a choice: they are the Heroicons the kit speaks.
 *
 * Only the application family is touched. The auth layouts already render for a
 * guest, that being their whole job, and every other view holding an
 * `auth()->user()` is behind an `auth` middleware. Pass your own family to the
 * constructor if your shell is called something else.
 */
final class OpenLayoutsToGuests implements Asks, Task
{
    private const string FAMILY = 'app';

    /**
     * What a way in shows when nobody has chosen, and the first answer offered.
     *
     * The words, because that is what the kit writes on a button — and because
     * it is the answer that leaves the icon to {@see IconButtons}, which is
     * where every other button in the tree gets one.
     */
    private const string SHOW = 'text';

    /**
     * What a way in can show, and the line each answer is shown as.
     *
     * Two answers, because only one of them is this task's to settle. A way in
     * is either a button with words on it or a drawing standing in for them,
     * and that is a question about the chrome: a header that is already a row
     * of icons wants another icon, a sidebar wants the words. Whether the words
     * get an icon beside them is a question about buttons, which is
     * {@see IconButtons}' to ask of every button at once rather than this one's
     * to ask twice.
     *
     * @var array<string, string>
     */
    private const array SHOWS = [
        'text' => 'The words, the way the kit writes a button',
        'icon' => 'An icon on its own, with the words as its aria-label',
    ];

    /**
     * The two icons a way in can wear, as Heroicons spells them.
     *
     * Heroicons because that is the set the kit speaks. Heroicons draws the
     * arrow going into the rectangle for signing in and out of it for signing
     * out, so the log out in the menu being guarded and the log in standing in
     * for it are the same drawing mirrored.
     *
     * @var array<string, string>
     */
    private const array ICONS = [
        'login' => 'arrow-right-end-on-rectangle',
        'register' => 'user-plus',
    ];

    /**
     * @param  string  $family  the delegating layout's filename, and the folder of variants beside it
     * @param  string  $show  what the ways in show — one of {@see SHOWS}
     */
    public function __construct(
        private readonly string $family = self::FAMILY,
        private readonly string $show = self::SHOW,
    ) {}

    public function key(): string
    {
        return 'guests-in-app-layouts';
    }

    public function group(): TaskGroup
    {
        return TaskGroup::Features;
    }

    public function label(): string
    {
        return 'Let the app layouts render for a guest';
    }

    public function hint(): string
    {
        return 'The signed-in chrome goes behind @auth';
    }

    public function appliesTo(Project $project): bool
    {
        $action = $this->action($project);

        foreach ($project->blades() as $path) {
            if ($action->regions($project->get($path), $path, $project) !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * The one thing to ask, named by the buttons it is about.
     *
     * The command names the task above its questions, so this one does not have
     * to carry it — but "the way in a guest gets" is a phrase only this task's
     * reader knows, and the buttons themselves are the thing the user can
     * picture. Which of them there are is already settled, registration having
     * survived `install:features` or not, so the prompt names the pair or the
     * one.
     *
     * @return list<Question>
     */
    public function questions(Project $project): array
    {
        return [new Question(
            key: 'show',
            label: $project->has(Feature::Registration)
                ? 'What should the log in and register buttons a guest gets show?'
                : 'What should the log in button a guest gets show?',
            options: self::SHOWS,
            default: self::SHOW,
            hint: 'They stand in the shell where the user menu is. Words are given an icon by the button task, where you run it.',
        )];
    }

    public function answered(Answers $answers): Task
    {
        return new self($this->family, $answers->get('show'));
    }

    public function contribute(Plan $plan, Project $project, Report $report): void
    {
        // In the reconcile stage, because the shell is not settled before it: a
        // target may have rewritten the chrome from its own stubs, and refit's
        // own layout tasks may have deleted or flattened half the family.
        $plan->add(Stage::Reconcile, $this->action($project));
    }

    private function action(Project $project): GuardSignedInChrome
    {
        return new GuardSignedInChrome(
            $this->family,
            $this->vocabulary($project),
            $project->has(Feature::Registration),
            $this->show === 'icon' ? self::ICONS : [],
            $this->show !== 'icon',
        );
    }

    /**
     * How the library this project is ending on spells its tags, which is what
     * the guest's way in is written in.
     *
     * Flux when nothing has been chosen yet, because Flux is what the kit ships.
     */
    private function vocabulary(Project $project): Vocabulary
    {
        return $project->target?->vocabulary() ?? (new FluxLibrary)->vocabulary();
    }
}
