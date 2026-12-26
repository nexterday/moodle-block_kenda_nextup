# Test plan

Tester: ______  Date: ______  Version: ______  Moodle: ______  Theme: ______

## Setup

Moodle 5.0 to 5.3 with `theme_kenda` and `local_kenda`. A course with completion tracking and three sections:

| Section | Activities |
| --- | --- |
| Start | page "Welcome & rules" (view), quiz "Check" (grade) |
| Practice | assignment (submit), only after "Check" is passed |
| End | page that opens next week |

A second course without completion tracking, a teacher, and two students.

Automatic tests, from the Moodle root:

```
vendor/bin/phpunit --testsuite block_kenda_nextup_testsuite
php admin/tool/behat/cli/run.php --tags=@block_kenda_nextup
```

## Cases

- [ ] TP-01 New student: "Welcome & rules" is next, with a button that opens it.
- [ ] TP-02 After reading it, the quiz is next, and the first part of the bar has grown.
- [ ] TP-03 During the attempt the block is empty.
- [ ] TP-04 Fail the quiz. The quiz stays next, and the assignment is not offered.
- [ ] TP-05 Pass it. The assignment is next.
- [ ] TP-06 Submit. The block says when the last page opens instead of offering it.
- [ ] TP-07 Everything done: the block says so, no button without a target.
- [ ] TP-08 Hide the next activity as a teacher. The student gets the one after it, without the name of the hidden one.
- [ ] TP-09 Dashboard: the course visited last. Visit the other course, which has no completion tracking, and look again.
- [ ] TP-10 As a teacher: nothing is shown. While editing, the block explains itself.
- [ ] TP-11 The second student sees only the own progress.
- [ ] TP-12 390 pixels wide, dark mode, and the bar with a screen reader.

## Real test

A course with 100 activities and restrictions between them. Ten students at different points work for a week. For each of them, compare
the block with the course page every day: the activity must be open, not done, and the first of its kind.

## Tracing a problem

The block is not there: is completion tracking on, in the course and for the site, and is the person a student? The wrong activity is
next: look at its completion rules, not at the tick alone. A manual tick counts, too.
