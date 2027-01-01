<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Unit tests for the condition.
 *
 * @package availability_activeenrol
 * @copyright 2022 Jorge C.
 * @copyright 2023 Completed by Valery Fremaux.
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace availability_activeenrol;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

use advanced_testcase;
use coding_exception;
use course_enrolment_manager;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot.'/enrol/locallib.php');


/**
 * Unit tests for the condition.
 *
 * @package availability_activeenrol
 * @copyright 2022 Jorge C.
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class condition_test extends advanced_testcase {
    /**
     * Load required classes.
     */
    public function setUp(): void {
        // Load the mock info class so that it can be used.
        global $CFG;
        require_once($CFG->dirroot.'/availability/tests/fixtures/mock_info.php');
        parent::setUp();
    }

    /**
     * Tests constructing and using condition.
     *
     * @covers \availability_activeenrol\condition::is_available()
     * @covers \availability_activeenrol\condition::get_description()
     * @throws coding_exception
     */
    public function test_usage(): void {
        global $CFG, $PAGE;
        $this->resetAfterTest();
        $CFG->enableavailability = true;
        $generator = self::getDataGenerator();

        // Generate course.
        $course = $generator->create_course();
        // Generate user and enrol with manual enrolment plugin.
        $manualuser = $generator->create_user();
        $generator->enrol_user($manualuser->id, $course->id, 'student', 'manual');

        // Generate user and enrol with self enrolment plugin.
        $selfuser = $generator->create_user();
        $generator->enrol_user($selfuser->id, $course->id, 'student', 'self');

        // Get users enrolments.
        $manager = new course_enrolment_manager($PAGE, $course);
        $manualuserenrolments = $manager->get_user_enrolments($manualuser->id);
        $selfuserenrolments = $manager->get_user_enrolments($selfuser->id);

        $info = new \core_availability\mock_info($course, $manualuser->id);

        // Get enrolment instances.
        $manualenrolinstance = reset($manualuserenrolments)->enrolmentinstance;
        $selfenrolinstance = reset($selfuserenrolments)->enrolmentinstance;

        // Ensure both enrolment plugins are enabled.
        $manualplugin = enrol_get_plugin('manual');
        $manualplugin->update_status($manualenrolinstance, ENROL_INSTANCE_ENABLED);

        $selfplugin = enrol_get_plugin('self');
        $selfplugin->update_status($selfenrolinstance, ENROL_INSTANCE_ENABLED);

        // Create condition: enrolment method must be manual.
        $cond = new condition((object) ['id' => (int) $manualenrolinstance->id]);

        // Check if available for a manual enrolled user when the condition is manual enrolment.
        $this->assertTrue($cond->is_available(false, $info, true, $manualuser->id));
        $this->assertFalse($cond->is_available(true, $info, true, $manualuser->id));

        // Check description.
        $information = $cond->get_description(false, false, $info);
        $information = \core_availability\info::format_info($information, $course);
        $this->assertEquals(get_string(
            'requires_activeenrol',
            'availability_activeenrol',
            reset($manualuserenrolments)->enrolmentinstancename
        ), $information);

        // Check description with inverse condition.
        $information = $cond->get_description(true, true, $info);
        $information = \core_availability\info::format_info($information, $course);
        $this->assertEquals(get_string(
            'requires_notactiveenrol',
            'availability_activeenrol',
            reset($manualuserenrolments)->enrolmentinstancename
        ), $information);

        // Check if available for a self enrolled user when the condition is manual enrolment.
        $info = new \core_availability\mock_info($course, $selfuser->id);
        $this->assertFalse($cond->is_available(false, $info, true, $selfuser->id));
        $this->assertTrue($cond->is_available(true, $info, true, $selfuser->id));

        /*
         * Now enrol self enrolled user with manual enrolment to check that is available when the condition is manual enrolment
         * and the user with multiple enrolments is enrolled with manual enrolment.
         */

        $generator->enrol_user($selfuser->id, $course->id, 'student', 'manual');
        $info = new \core_availability\mock_info($course, $selfuser->id);
        $this->assertTrue($cond->is_available(false, $info, true, $selfuser->id));
        $this->assertFalse($cond->is_available(true, $info, true, $selfuser->id));

        // TODO:
        // Tests to add :
        // turn off the user's manual enrolment status to 1 and test again on 'enabled' condition option.

        // Setup valid dates to enrol and test again on 'valid' condition.

        // Setup invalid dates (out of 'now' range) to enrol and test again on 'valid' condition.
    }

    /**
     * Tests the constructor including error conditions. Also tests the
     * string conversion feature (intended for debugging only).
     *
     * @covers \availability_activeenrol\condition::__construct()
     * @throws coding_exception
     */
    public function test_constructor(): void {
        // Invalid id (not int).
        $structure = (object) ['id' => 'bourne'];
        try {
            $cond = new condition($structure);
            $this->fail();
        } catch (coding_exception $e) {
            $this->assertStringContainsString('Invalid ->id', $e->getMessage());
        }

        // Valid (with id).
        $structure->id = 123;
        $cond = new condition($structure);
        $this->assertEquals('{activeenrol:#123}', (string) $cond);
    }

    /**
     * Tests the save() function.
     *
     * @covers \availability_activeenrol\condition::save()
     */
    public function test_save(): void {
        $structure = (object) ['id' => 123];
        $cond = new condition($structure);
        $structure->type = 'activeenrol';
        $this->assertEquals($structure, $cond->save());

        $structure = (object) [];
        $cond = new condition($structure);
        $structure->type = 'activeenrol';
        $this->assertEquals($structure, $cond->save());
    }
}
