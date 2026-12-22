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

use block_kenda_nextup\output\next_step;

/**
 * Block with the next step in a course and the progress of the person.
 *
 * @package    block_kenda_nextup
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_kenda_nextup extends block_base {
    /**
     * Sets the title.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_kenda_nextup');
    }

    /**
     * Returns where the block can be added.
     *
     * @return bool[]
     */
    public function applicable_formats() {
        return ['my' => true, 'course-view' => true, 'mod' => true, 'all' => false];
    }

    /**
     * Returns the content. Without a next step or progress there is none, and the block does not show.
     *
     * @return stdClass
     */
    public function get_content() {
        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = (object) ['text' => '', 'footer' => ''];
        // In a quiz, nothing leads away from the questions.
        if (!isloggedin() || isguestuser() || str_starts_with($this->page->pagetype, 'mod-quiz-attempt')) {
            return $this->content;
        }
        $step = next_step::create($this->page);
        if ($step) {
            $output = $this->page->get_renderer('core');
            $this->content->text = $output->render_from_template(
                'block_kenda_nextup/next_step',
                $step->export_for_template($output),
            );
        } else if ($this->page->user_is_editing()) {
            $this->content->text = html_writer::tag('p', get_string('note', 'block_kenda_nextup'), ['class' => 'mb-0']);
        }
        return $this->content;
    }
}
