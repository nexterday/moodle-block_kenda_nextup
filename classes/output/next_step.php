<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace block_kenda_nextup\output;

use context_course;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use moodle_page;
use moodle_url;
use theme_kenda\local\course_list;
use theme_kenda\local\course_path;
use theme_kenda\local\path_unit;
use theme_kenda\output\home;

/**
 * The next step in a course and how much of it is done. It is about the person alone and never compares.
 *
 * @package    block_kenda_nextup
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class next_step implements renderable, templatable {
    /** @var int With more units than this, the bar has one part. */
    private const MAX_PARTS = 12;

    /**
     * Creates the content of the block.
     *
     * @param course_path $path The way through the course.
     * @param bool $namescourse Whether to say which course it is.
     */
    private function __construct(
        /** @var course_path The way through the course. */
        private readonly course_path $path,
        /** @var bool Whether to say which course it is. */
        private readonly bool $namescourse,
    ) {
    }

    /**
     * Creates the content for a page.
     *
     * @param moodle_page $page The page.
     * @return self|null Null if there is no progress, such as for teachers or in courses without completion.
     */
    public static function create(moodle_page $page): ?self {
        $incourse = (int) $page->course->id !== (int) SITEID;
        $path = $incourse ? new course_path($page->course) : home::find_path((new course_list())->get_studied());
        return $path?->tracked ? new self($path, !$incourse) : null;
    }

    /**
     * Returns the data for the template.
     *
     * @param renderer_base $output The renderer.
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $course = $this->path->course;
        $next = $this->path->get_next();
        $locked = $next ? null : $this->path->get_first_locked();
        return [
            'course' => $this->namescourse
                ? format_string($course->fullname, true, ['context' => context_course::instance($course->id)]) : '',
            'courseurl' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            'next' => $next ? [
                'name' => $next->cm->get_formatted_name(),
                'type' => $next->cm->get_module_type_name(),
                'url' => $next->cm->url->out(false),
            ] : null,
            'locked' => $locked ? [
                'name' => $locked->cm->get_formatted_name(),
                'reason' => $this->path->get_reason($locked),
            ] : null,
            'alldone' => !$next && !$locked,
            'done' => get_string('done', 'block_kenda_nextup', [
                'done' => $this->path->count_done(),
                'total' => $this->path->count_tracked(),
            ]),
            'parts' => $this->export_parts(),
        ];
    }

    /**
     * Returns the parts of the bar, one for each unit that counts.
     *
     * @return array[]
     */
    private function export_parts(): array {
        $units = array_filter($this->path->units, fn(path_unit $unit) => $unit->count_tracked() > 0);
        if (count($units) > self::MAX_PARTS) {
            return [self::export_part($this->path->count_done(), $this->path->count_tracked())];
        }
        return array_values(array_map(
            fn(path_unit $unit) => self::export_part($unit->count_done(), $unit->count_tracked()),
            $units,
        ));
    }

    /**
     * Returns a part of the bar.
     *
     * @param int $done Number of steps that are done.
     * @param int $total Number of steps.
     * @return array
     */
    private static function export_part(int $done, int $total): array {
        return ['percent' => (int) floor($done / $total * 100)];
    }
}
