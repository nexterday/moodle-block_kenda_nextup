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

namespace block_kenda_nextup;

use block_kenda_nextup\output\next_step;
use completion_info;
use context_system;
use moodle_page;
use moodle_url;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the content of the block.
 *
 * @package    block_kenda_nextup
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(next_step::class)]
#[CoversClass(\block_kenda_nextup::class)]
final class next_step_test extends \advanced_testcase {
    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * Creates a course with activities in units of their own, and signs a student in.
     *
     * @param int $units Number of units.
     * @return array The course and the ids of the activities.
     */
    private function create_course(int $units = 2): array {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['fullname' => 'Biology', 'enablecompletion' => 1, 'numsections' => $units]);
        $cmids = array_map(fn(int $section) => (int) $generator->create_module('page', [
            'course' => $course->id,
            'name' => "Page {$section}",
            'section' => $section,
            'completion' => COMPLETION_TRACKING_MANUAL,
        ])->cmid, range(1, $units));
        $this->setUser($generator->create_and_enrol($course));
        return [$course, $cmids];
    }

    /**
     * Returns the text of the block on a page.
     *
     * @param \stdClass|null $course The course, null for the dashboard.
     * @param string $type The page type.
     * @return string HTML.
     */
    private function get_text(?\stdClass $course, string $type = 'course-view-topics'): string {
        global $CFG;

        require_once("{$CFG->dirroot}/blocks/moodleblock.class.php");
        $page = new moodle_page();
        $page->set_url(new moodle_url('/my/'));
        if ($course) {
            $page->set_course($course);
        } else {
            $page->set_context(context_system::instance());
        }
        $page->set_pagetype($type);
        $block = block_instance('kenda_nextup');
        $block->page = $page;
        return $block->get_content()->text;
    }

    /**
     * Marks activities as done.
     *
     * @param \stdClass $course The course.
     * @param int[] $cmids The activities.
     */
    private function complete(\stdClass $course, array $cmids): void {
        foreach ($cmids as $cmid) {
            (new completion_info($course))->update_state(get_fast_modinfo($course)->get_cm($cmid), COMPLETION_COMPLETE);
        }
    }

    /**
     * In a course, the block has the next step and one part of the bar for each unit.
     */
    public function test_course(): void {
        [$course, $cmids] = $this->create_course();
        $this->complete($course, [$cmids[0]]);

        $html = $this->get_text($course);
        $this->assertStringContainsString("/mod/page/view.php?id={$cmids[1]}", $html);
        $this->assertStringContainsString('1 of 2 steps done', $html);
        $this->assertStringContainsString('width: 100%', $html);
        $this->assertStringContainsString('width: 0%', $html);
        $this->assertStringNotContainsString('Biology', $html);

        $this->complete($course, [$cmids[1]]);
        $this->assertStringContainsString('Everything is done', $this->get_text($course));
    }

    /**
     * On the dashboard, the block names the course.
     */
    public function test_dashboard(): void {
        $this->create_course();
        $html = $this->get_text(null, 'my-index');
        $this->assertStringContainsString('Biology', $html);
        $this->assertStringContainsString('Page 1', $html);

        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame('', $this->get_text(null, 'my-index'));
    }

    /**
     * What comes next can still be locked.
     */
    public function test_locked(): void {
        [$course, $cmids] = $this->create_course(1);
        $this->getDataGenerator()->create_module('page', [
            'course' => $course->id,
            'name' => 'Exam',
            'completion' => COMPLETION_TRACKING_MANUAL,
            'availability' => json_encode([
                'op' => '&',
                'c' => [['type' => 'date', 'd' => '>=', 't' => time() + WEEKSECS]],
                'showc' => [true],
            ]),
        ]);
        $this->complete($course, $cmids);

        $html = $this->get_text($course);
        $this->assertStringContainsString('Exam', $html);
        $this->assertStringContainsString('Available from', $html);
        $this->assertStringNotContainsString('btn', $html);
    }

    /**
     * A course with a lot of units has a bar with one part.
     */
    public function test_many_units(): void {
        [$course, $cmids] = $this->create_course(20);
        $this->complete($course, array_slice($cmids, 0, 5));

        $html = $this->get_text($course);
        $this->assertSame(1, substr_count($html, 'block-kenda-nextup-part'));
        $this->assertStringContainsString('width: 25%', $html);
    }

    /**
     * Teachers, guests and people in a quiz see nothing. So do courses without completion.
     */
    public function test_nothing_to_show(): void {
        [$course] = $this->create_course();
        $this->assertNotSame('', $this->get_text($course));
        $this->assertSame('', $this->get_text($course, 'mod-quiz-attempt'));

        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'editingteacher'));
        $this->assertSame('', $this->get_text($course));
        $this->setGuestUser();
        $this->assertSame('', $this->get_text($course));

        $other = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($other));
        $this->assertSame('', $this->get_text($other));
    }

    /**
     * The block has the capabilities that Moodle asks for when somebody adds it.
     */
    public function test_capabilities(): void {
        foreach (['block/kenda_nextup:addinstance', 'block/kenda_nextup:myaddinstance'] as $name) {
            $this->assertNotNull(get_capability_info($name));
        }
    }
}
