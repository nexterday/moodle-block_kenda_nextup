# Kenda next step

A block for Moodle that shows students what to do next in a course.

After a week away, it takes time to find the place where one stopped. This block names the next activity and offers
one button to continue. A bar shows how much of the course is done.

Kenda is a hobby project, inspired by watching a little kid navigate a Moodle LMS. Version 0.1.0 is a development version and
**not ready for production**.

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/figure-1-dark.svg"><img src="docs/images/figure-1-light.svg" width="100%" alt="Figure 1. Three questions in order. Is a new step open: show the first one. Was a step not passed: offer it again. Is a step still locked: say what opens it. If the answer is always no, everything is done."></picture>

*Figure 1. The block always gives one answer. New work comes before a second try.*

> [!IMPORTANT]
> **Which plugins are needed.** This block needs the [Kenda theme](https://github.com/nexterday/moodle-theme_kenda)
> (`theme_kenda`) and the [Kenda engine](https://github.com/nexterday/moodle-local_kenda) (`local_kenda`). The theme must be
> installed, but the site may use another one. The blocks [Your teachers](https://github.com/nexterday/moodle-block_kenda_instructor)
> and [Quick links](https://github.com/nexterday/moodle-block_kenda_vault) are optional.

## What students see

![The block with the next step, a button to continue and the progress](docs/screenshots/block.png)

*Figure 2. The block in a course. The bar has one part for each unit.*

In a course, the block follows the order of that course. On the dashboard, it shows the course that
was visited last and still has something to do.

## Design

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/table-design-dark.svg"><img src="docs/images/table-design-light.svg" width="100%" alt="Show one step, not a list. Reason: One clear way to continue. Cost: Other open work is not named. Use Moodle&#x27;s completion tracking. Reason: No second record of progress. Cost: Courses without it have no block. Show only the own progress. Reason: Students are not compared. Cost: Teachers see no overview here."></picture>

## Scope

Teachers do not see the block, except for a note while they edit the page. The Kenda theme already shows the next step at the top
of the dashboard. With that theme, the block is most useful inside courses. It has no settings, and it stays empty during
a quiz attempt.

By default, teachers and managers may add it to a course, and everybody to their own dashboard.

## Evidence

Version 0.1.0 passes 6 unit tests and 3 browser scenarios on Moodle 5.0 and 5.3, with PostgreSQL and Chrome. It was tested with the
Kenda theme and with Boost; other themes were not tried.

Not tested: Moodle 5.1 and 5.2, MySQL, Safari, real phones, and courses with hundreds of activities. Try it on a copy of your site first. The
[test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Operation

The block needs Moodle 5.0 to 5.3 and PHP 8.2 or later.

1. Install the Kenda theme, then the Kenda engine.
2. Copy this plugin to `blocks/kenda_nextup` (`public/blocks/kenda_nextup` from Moodle 5.1).
3. Open **Site administration > Notifications** and follow the steps.

The block stores nothing. It reads the completion of activities, which Moodle keeps.

Further reading: [changes](CHANGELOG.md), [upgrading](UPGRADING.md), [support](SUPPORT.md), [contributing](CONTRIBUTING.md).
Please report security problems as described in the [security policy](SECURITY.md).

## Colophon

| Checks on `main` | Current release | Moodle | Licence |
|:--|:--|:--|:--|
| [![Result of the latest checks](https://img.shields.io/github/actions/workflow/status/nexterday/moodle-block_kenda_nextup/ci.yml?branch=main&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_nextup/actions/workflows/ci.yml) | [![Latest release](https://img.shields.io/github/v/release/nexterday/moodle-block_kenda_nextup?include_prereleases&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_nextup/releases) | 5.0 to 5.3 | [GNU GPL v3 or later](LICENSE) |

Copyright 2026 [Nexterday](https://github.com/nexterday). Use at your own risk.
