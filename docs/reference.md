# Kenda next step: reference

## How the step is chosen

<picture><source media="(prefers-color-scheme: dark)" srcset="images/figure-1-dark.svg"><img src="images/figure-1-light.svg" width="100%" alt="Three questions in order. Is a new step open: show the first one. Was a step not passed: offer it again. Is a step still locked: say what opens it. If the answer is always no, everything is done."></picture>

The block always gives one answer. New work comes before a second try.

- Steps are read in the order of the course. Only activities with completion tracking count.
- What a teacher has hidden completely is not counted and not named.
- In a course, the block follows the order of that course. On the dashboard, it looks at the three courses visited last and takes the first
  one with an open step.
- The bar has one part for each unit. With more than twelve units, it has a single part.

## Design decisions

| Decision | Reason | Cost |
| --- | --- | --- |
| Show one step, not a list | One clear way to continue | Other open work is not named |
| Use Moodle's completion tracking | No second record of progress | Courses without it have no block |
| Show only the own progress | Students are not compared | Teachers see no overview here |
