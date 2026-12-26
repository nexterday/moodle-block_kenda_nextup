# Kenda next step

A block for Moodle with the next step in a course and how much of it is done. It belongs to the
[Kenda theme](https://github.com/Nexterday/moodle-theme_kenda) and was also tested with Boost. A hobby project, inspired by
watching a little kid navigate a Moodle LMS.

> [!IMPORTANT]
> **Part of Kenda.** This block needs the theme and the engine. The other blocks are optional:
>
> - **[Kenda theme](https://github.com/nexterday/moodle-theme_kenda)** (`theme_kenda`), required: the look, the dashboard, courses and navigation
> - **[Kenda engine](https://github.com/nexterday/moodle-local_kenda)** (`local_kenda`), required: presets for kids, school, university, training, enterprise and medicine, the Studio, your own links, the inbox and the overviews for teaching and administration
> - **[Your teachers](https://github.com/nexterday/moodle-block_kenda_instructor)** (`block_kenda_instructor`): a block with the teachers, their office hours and a button to write to them
> - **[Quick links](https://github.com/nexterday/moodle-block_kenda_vault)** (`block_kenda_vault`): a block with links and icons

**Status:** development version 0.1.0, not ready for production.

![The block Next step](docs/screenshots/block.png)

## What it does

- **What comes next.** The first activity that is open and not done yet, with one button to go on. On the dashboard, it is the one
  of the course that was visited last.
- **What is missing.** If the next activity is not open yet, the block says what has to happen first.
- **How far it is.** One bar with a part for each unit. It only shows the progress of the person, never that of others.

Teachers, and people in a course without completion tracking, do not see the block. While editing, it explains itself.
During an attempt of a quiz it is empty.

## Requirements

- Moodle 5.0 to 5.3
- PHP 8.2 or later, as required by your Moodle version
- The Kenda theme (`theme_kenda`) and its companion plugin (`local_kenda`) have to be installed. The theme does not have to be
  in use.

## Tested with

In December 2026, with automatic tests. "Not tested" does not mean that it fails, only that nobody has tried.

| | Tested | Not tested |
| --- | --- | --- |
| Moodle | 5.0.12 and 5.3.2 | 5.1, 5.2 |
| PHP | 8.3 | 8.2, 8.4 |
| Database | MariaDB 11.4, PostgreSQL 17 | MySQL |
| Browser | Firefox 162 with Moodle 5.3, Chromium 156 with Moodle 5.0 and 5.3, both on Linux | Safari, Edge, Chrome on Windows and macOS |
| Device | Windows of the size of a computer and of a phone | Real phones and tablets, the Moodle app |
| Theme | Kenda and Boost | All others |

## Quality

| What | How much (version 0.1.0) |
| --- | --- |
| Unit tests | 6 tests with 21 checks, on Moodle 5.0 and 5.3 with PostgreSQL |
| Browser tests | 3 scenarios with 37 steps in Chrome, on Moodle 5.0 and 5.3 |

Not tested: real phones, MySQL, and courses with hundreds of activities. These numbers do not replace a trial on your own site. The [test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Installation

1. Install the Kenda theme and `local_kenda`.
2. Copy this plugin to `blocks/kenda_nextup` (`public/blocks/kenda_nextup` in Moodle 5.1 and later).
3. Open **Site administration > Notifications** and follow the steps.

## Using the block

The block can be added to the dashboard, to courses and to activities, once on each page. It has no settings.

## Capabilities

| Capability | Allows to | Default roles |
| --- | --- | --- |
| `block/kenda_nextup:addinstance` | Add the block to a page | Teacher, manager |
| `block/kenda_nextup:myaddinstance` | Add the block to the own dashboard | Authenticated user |

## Privacy

The block does not store anything. It shows the completion of activities, which Moodle keeps.

## Limitations

- The course needs completion tracking.
- With the Kenda theme, the top of the dashboard already has the next step. There, the block is most useful in courses.

## Contributing and support

See [CONTRIBUTING.md](CONTRIBUTING.md) and [SUPPORT.md](SUPPORT.md). Report security problems as described in
[SECURITY.md](SECURITY.md).

## License

Copyright 2026 [Nexterday](https://github.com/Nexterday). GNU GPL v3 or later, see [LICENSE](LICENSE).
Use at your own risk.
