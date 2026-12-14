<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tasks;

use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Libraries\FluxLibrary;
use Onelegdev\Refit\Libraries\Vocabulary;
use Onelegdev\Refit\Plan\Actions\IconLabelledButtons;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Plan\Stage;
use Onelegdev\Refit\Project\Project;

/**
 * Put an icon on the kit's buttons.
 *
 * The kit ships two buttons wearing an icon and several dozen that are words
 * alone. Both of the two are in the teams kits — `plus` on "New team",
 * `user-plus` on "Invite member" — so the starter kit has already decided that a
 * button with an icon is how it wants to look, and then written every other one
 * without one. "Save", "Cancel", "Delete account", "Log out", "Reset password":
 * all text, in a shell whose sidebar, navbar and user menu are nothing but
 * icon-and-label rows.
 *
 * This finishes the job. Each button's own label picks its icon, out of
 * {@see ICONS} — a table of the words the five variations actually put on a
 * button, because that is the set refit can answer for. A label refit has never
 * seen gets no icon and is named in the run report instead of being matched on a
 * guess; "Keep invitation" is deliberately not in the table, there being no icon
 * for declining to cancel something that is not the one for cancelling it.
 *
 * Nothing is asked, because nothing here is a choice the project cannot make for
 * itself. The icons are the kit's own labels read back, spelled in Heroicons,
 * the set the kit speaks and Flux draws without any file of its own.
 *
 * It runs after the tasks that write buttons of their own, so their buttons are
 * read the way the kit's are. {@see OpenLayoutsToGuests} asks only whether a
 * guest's way in is a button with words on it or an icon standing in for them,
 * and leaves the icon to this sweep either way: a way in made of words is given
 * the one its label asks for, and one that is already an icon has made the
 * decision itself and is left alone.
 *
 * Pass your own table to the constructor to name your application's own buttons.
 * It replaces this one rather than adding to it, so {@see ICONS} is public to
 * spread: labels are matched without regard to case or to how the tag happens to
 * be wrapped, and the names are Heroicons'.
 *
 *     Refit::task(new IconButtons([...IconButtons::ICONS, 'publish' => 'cloud-arrow-up']));
 */
final class IconButtons implements Task
{
    /**
     * The button as the kit writes it, which is what is on disk when this is
     * asked whether it applies.
     */
    private const string TAG = 'flux:button';

    /**
     * The attribute a leading icon goes on.
     *
     * There is nothing to ask the vocabulary for here. What the vocabulary does
     * answer is the wider question of which attributes mean a button has already
     * named an icon — {@see Vocabulary::$nameAttributes}.
     */
    private const string ATTRIBUTE = 'icon';

    /**
     * The icon each button label wants, as Heroicons spells it.
     *
     * Heroicons because that is the set the kit speaks, and the one Flux draws
     * without an override file.
     *
     * The labels are the kit's own, lower-cased, across all five variations. A
     * pair that undoes itself gets one drawing and its opposite — "View recovery
     * codes" and "Hide recovery codes" are the eye and the eye crossed out — and
     * a button that removes something gets the trash whatever it is removing,
     * because what the user is about to lose is the part worth drawing.
     *
     * A handful of them are icons the kit chose itself, recorded here rather than
     * decided: the recovery codes already read this way, so a project that wrote
     * one of those buttons bare gets back what the kit would have given it.
     *
     * @var array<string, string>
     */
    public const array ICONS = [
        'accept' => 'check',
        'add passkey' => 'finger-print',
        'back' => 'chevron-left',
        'cancel' => 'x-mark',
        'cancel invitation' => 'trash',
        'confirm' => 'check',
        'continue' => 'chevron-right',
        'create account' => 'user-plus',
        'create team' => 'plus',
        'decline' => 'x-mark',
        'delete account' => 'trash',
        'delete team' => 'trash',
        // The lock for turning it on, and the crossed-out circle for turning it
        // off: an open lock would read as the state rather than as the control.
        'disable 2fa' => 'x-circle',
        'email password reset link' => 'envelope',
        'enable 2fa' => 'lock-closed',
        'hide recovery codes' => 'eye-slash',
        'invite member' => 'user-plus',
        'leave team' => 'arrow-right-start-on-rectangle',
        'log in' => 'arrow-right-end-on-rectangle',
        'log out' => 'arrow-right-start-on-rectangle',
        'new team' => 'plus',
        'regenerate codes' => 'arrow-path',
        'register' => 'user-plus',
        'remove member' => 'trash',
        'remove passkey' => 'trash',
        'resend verification email' => 'envelope',
        'reset password' => 'key',
        'save' => 'check',
        'send invitation' => 'envelope',
        'view recovery codes' => 'eye',
    ];

    /**
     * @param  array<string, string>  $icons  label => the Heroicons name it wants
     */
    public function __construct(
        private readonly array $icons = self::ICONS,
    ) {}

    public function key(): string
    {
        return 'icon-buttons';
    }

    public function group(): TaskGroup
    {
        return TaskGroup::Appearance;
    }

    public function label(): string
    {
        return 'Put an icon on the buttons that have none';
    }

    public function hint(): string
    {
        return 'Each label gets the icon that goes with it';
    }

    public function appliesTo(Project $project): bool
    {
        $action = $this->action($project);

        foreach ($project->blades() as $path) {
            if ($action->names($project->get($path)) !== []) {
                return true;
            }
        }

        return false;
    }

    public function contribute(Plan $plan, Project $project, Report $report): void
    {
        // In the reconcile stage, because the buttons are not settled before it:
        // refit's own structure tasks move the files they are written in.
        $plan->add(Stage::Reconcile, $this->action($project));
    }

    /**
     * The sweep over the kit's buttons.
     */
    private function action(Project $project): IconLabelledButtons
    {
        return new IconLabelledButtons(
            self::TAG,
            self::ATTRIBUTE,
            $this->icons,
            $this->vocabulary($project)->nameAttributes,
        );
    }

    /**
     * How the library this project is ending on names an icon.
     *
     * Flux when nothing has been chosen yet, because Flux is what the kit ships.
     */
    private function vocabulary(Project $project): Vocabulary
    {
        return $project->target?->vocabulary() ?? (new FluxLibrary)->vocabulary();
    }
}
