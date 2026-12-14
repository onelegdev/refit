<?php

declare(strict_types=1);

namespace Onelegdev\Refit\Tasks;

use Onelegdev\Refit\Contracts\Task;
use Onelegdev\Refit\Libraries\FluxLibrary;
use Onelegdev\Refit\Libraries\Vocabulary;
use Onelegdev\Refit\Plan\Actions\IconSettingsSections;
use Onelegdev\Refit\Plan\Plan;
use Onelegdev\Refit\Plan\Report;
use Onelegdev\Refit\Plan\Stage;
use Onelegdev\Refit\Project\Project;

/**
 * Put an icon on each settings section, in the menu and over the page.
 *
 * The settings sub-navigation is the one navlist the kit writes without icons.
 * Every other nav row in the shell has one — Dashboard, Repository,
 * Documentation, the user menu's own Settings and Log out — and then the page
 * those rows open puts four words in a column and a heading above the form.
 *
 * This gives each section a drawing, everywhere the section is named: on its row
 * in the menu, over the page that row opens, and over each section written
 * further down that page — the security page's two-factor and passkey blocks are
 * headings of their own under the layout's. The page heading is the
 * useful half on a narrow screen, where the menu scrolls away above the fold and
 * the heading is the only thing left saying which of the four you are on — so
 * the layout learns an `icon` prop, and each page passes the one its own heading
 * asks for.
 *
 * Nothing is asked, because nothing here is a choice the project cannot make for
 * itself: the sections are the kit's own, and the icons are their labels read
 * back out of {@see ICONS}. A label refit has never seen gets no icon and is
 * named in the run report instead, which is what a project's own settings
 * section gets — the page keeps the heading it always had, the menu row keeps its
 * words, and the note says which.
 *
 * Pass your own table to the constructor to name your application's own
 * sections. It replaces this one rather than adding to it, so {@see ICONS} is
 * public to spread: labels are matched without regard to case or to how the tag
 * happens to be wrapped, and the names are Heroicons'.
 *
 *     Refit::task(new IconSettings([...IconSettings::ICONS, 'billing' => 'credit-card']));
 */
final class IconSettings implements Task
{
    /**
     * The icon each settings section wants, as Heroicons spells it.
     *
     * Heroicons because that is the set the kit speaks, and the one Flux draws
     * without an override file.
     *
     * The labels are the kit's own, lower-cased, across all five variations —
     * and they are three kinds of label at once, because a section is named
     * wherever it is written. "Security" is the words on the menu row; "Update
     * password" is the heading on the page that row opens; "Passkeys" and
     * "Two-factor authentication" are the sections further down the same page.
     * Each is answered on its own terms rather than one being made to stand for
     * the others, so the shield marks the section, the key marks the form at the
     * top of it, and the padlock and the fingerprint mark the two below.
     *
     * @var array<string, string>
     */
    public const array ICONS = [
        'appearance' => 'swatch',
        'passkeys' => 'finger-print',
        'profile' => 'user',
        'security' => 'shield-check',
        'teams' => 'users',
        // The lock for the second factor, because the shield is already the
        // section it sits in and a padlock is what the kit's own "Enable 2FA"
        // button wears.
        'two-factor authentication' => 'lock-closed',
        'update password' => 'key',
    ];

    /**
     * @param  array<string, string>  $icons  section label => the Heroicons name it wants
     */
    public function __construct(
        private readonly array $icons = self::ICONS,
    ) {}

    public function key(): string
    {
        return 'icon-settings';
    }

    public function group(): TaskGroup
    {
        return TaskGroup::Appearance;
    }

    public function label(): string
    {
        return 'Put an icon on the settings sections';
    }

    public function hint(): string
    {
        return 'On the menu row and over the heading';
    }

    public function appliesTo(Project $project): bool
    {
        $action = $this->action((new FluxLibrary)->vocabulary());

        foreach ($project->blades() as $path) {
            if ($action->names($project->get($path)) !== []) {
                return true;
            }
        }

        return false;
    }

    public function contribute(Plan $plan, Project $project, Report $report): void
    {
        // In the reconcile stage, because the settings pages are not settled
        // before it: a target renames every tag in the tree from its own map and
        // moves the label on a nav row into an attribute, and refit's own
        // structure tasks move the layout out of the pages folder.
        $plan->add(Stage::Reconcile, $this->action($this->vocabulary($project)));
    }

    /**
     * The sweep, aimed at one library's spelling of the components it rewrites.
     *
     * Two spellings are in play across a run: Flux's, which is what is on disk
     * when the task is asked whether it applies, and the one the project ends
     * on, which is what the plan rewrites.
     */
    private function action(Vocabulary $vocabulary): IconSettingsSections
    {
        return new IconSettingsSections($vocabulary, $this->icons);
    }

    /**
     * How the library this project is ending on spells its components.
     *
     * Flux when nothing has been chosen yet, because Flux is what the kit ships.
     */
    private function vocabulary(Project $project): Vocabulary
    {
        return $project->target?->vocabulary() ?? (new FluxLibrary)->vocabulary();
    }
}
