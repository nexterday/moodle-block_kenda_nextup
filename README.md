# Kenda next step

A block for Moodle that shows students what to do next in a course.

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/overview-dark.svg"><img src="docs/images/overview-light.svg" width="100%" alt="A student comes back to a course after a week. Without the block, there is a long list of activities, and the place where the student stopped has to be found. With the block, the next step has a name, Light and leaves, a button to continue, and a bar that shows 4 of 11 steps done."></picture>

The block is for students. It appears beside a course and its activities, or on the dashboard. The bar has one part for each unit of the course.

Kenda is a hobby project, inspired by watching a little kid navigate a Moodle LMS. Version 0.1.0 is a development version and
**not ready for production**.

> [!IMPORTANT]
> **Which plugins are needed.** This block needs two others: the [Kenda theme](https://github.com/nexterday/moodle-theme_kenda)
> (`theme_kenda`), which finds the next step, and the
> [Kenda engine](https://github.com/nexterday/moodle-local_kenda) (`local_kenda`), which adds presets, a list of work to grade and an inbox. The theme
> must be installed, but the site may use another one.
>
> Two more blocks are optional: [Your teachers](https://github.com/nexterday/moodle-block_kenda_instructor) shows whom to ask, [Quick links](https://github.com/nexterday/moodle-block_kenda_vault) leads to places such as the library.

## What happens when ...

Four cases, drawn as a check list with the bar below. The block itself shows only the step marked *next*, and the bar.

### ... a quiz was not passed?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-1-dark.svg"><img src="docs/images/scene-1-light.svg" width="100%" alt="Three steps. A student did not pass the cell quiz. Another new step, Draw a cell, is open and comes next. When it is done, the block offers the quiz again. When the quiz is passed, everything is done."></picture>

**Teacher:** sets a passing grade as a condition for completing the quiz. The block does not check if the student has attempts left.

### ... the next step is not open yet?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-2-dark.svg"><img src="docs/images/scene-2-light.svg" width="100%" alt="Three steps. Two steps are done and the last one, Exam review, is closed. The block names it and says: available from 12 January. On that day it opens, and the block has a button for it."></picture>

**Student:** waits, or does what the block says. A closed step is named only if the teacher lets students see its condition.

### ... a teacher hides an activity?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-3-dark.svg"><img src="docs/images/scene-3-light.svg" width="100%" alt="Three steps. The cell quiz is next. A teacher hides the quiz to change it. The student gets the step after it, Draw a cell, and the block does not name the quiz."></picture>

**Teacher:** nothing else to do. When the quiz is shown again, it is the next step again.

### ... a student has several courses?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-4-dark.svg"><img src="docs/images/scene-4-light.svg" width="100%" alt="Three steps on the dashboard. Biology was visited last, and the block shows its next step, Draw a cell. Biology is finished. The block now shows the next step in History, Letters home."></picture>

**Student:** puts the block on the dashboard. It looks at the three courses visited last. Inside a course, it always follows that course.

## In a course

![The block with the next step, a button to continue and the progress](docs/screenshots/block.png)

## What it cannot do

- **It needs completion tracking.** In a course without it, there is no block.
- **It names one step only.** Other open work is not listed.
- **Teachers get no overview.** They see only a note while they edit the page.
- **It does not appear during a quiz attempt,** so that nothing leads away from the questions.

The Kenda theme already shows the next step at the top of the dashboard. With that theme, the block is most useful inside courses.

## Evidence

Version 0.1.0 passes 6 unit tests and 3 browser scenarios on Moodle 5.0 and 5.3, with PostgreSQL and Chrome. It was tested with the
Kenda theme and with Boost; other themes were not tried.

Not tested: Moodle 5.1 and 5.2, MySQL, Safari, real phones, and courses with hundreds of activities. Try it on a copy of your site first. The
[test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Set it up

The block needs Moodle 5.0 to 5.3 and PHP 8.2 or later.

1. Install the Kenda theme, then the Kenda engine.
2. Copy this plugin to `blocks/kenda_nextup` (`public/blocks/kenda_nextup` from Moodle 5.1).
3. Open **Site administration > Notifications** and follow the steps.
4. Turn on completion tracking in the course, turn editing on, and add the block **Next step**. It has no settings.

By default, teachers and managers may add it to a course, and everybody to their own dashboard. The block stores nothing. It reads the
completion of activities, which Moodle keeps.

## Read more

| You want to | Page |
|:--|:--|
| Know how the step is chosen, and why | [Reference](docs/reference.md) |
| Install a new version | [Upgrading](UPGRADING.md), [changes](CHANGELOG.md) |
| Ask for help or take part | [Support](SUPPORT.md), [contributing](CONTRIBUTING.md) |
| Report a security problem | [Security policy](SECURITY.md) |

## Colophon

| Checks on `main` | Current release | Moodle | Licence |
|:--|:--|:--|:--|
| [![Result of the latest checks](https://img.shields.io/github/actions/workflow/status/nexterday/moodle-block_kenda_nextup/ci.yml?branch=main&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_nextup/actions/workflows/ci.yml) | [![Latest release](https://img.shields.io/github/v/release/nexterday/moodle-block_kenda_nextup?include_prereleases&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_nextup/releases) | 5.0 to 5.3 | [GNU GPL v3 or later](LICENSE) |

Copyright 2026 [Nexterday](https://github.com/nexterday). Use at your own risk.
