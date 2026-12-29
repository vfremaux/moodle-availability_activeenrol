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
 * Language strings.
 *
 * @package availability_activeenrol
 * @copyright 2022 Jorge C.
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$string['any'] = 'Enrolment method attached (any state)';
$string['description'] = 'Allow only students who belong to a specified enrolment method with valid option.';
$string['enabled'] = 'Active enrolment method attached';
$string['error_selectactiveenrol'] = 'You must select a enrolment method.';
$string['error_selectstate'] = 'You must select a enrol state.';
$string['missing'] = '(Missing enrolment method)';
$string['pluginname'] = 'Restriction by enrolment method with valid option';
$string['privacy:metadata'] = 'The Restriction by enrolment method plugin does not store any personal data.';
$string['requires_enabledenrol'] = 'You have enrollement in enabled <strong>{$a}</strong>';
$string['requires_enrol'] = 'You are enrolled in <strong>{$a}</strong>';
$string['requires_notenabledenrol'] = 'You have not enrollement in enabled <strong>{$a}</strong>';
$string['requires_notenrol'] = 'You are not enrolled inhave <strong>{$a}</strong>';
$string['requires_notvalidenrol'] = 'You do not have valid enrollement in <strong>{$a}</strong>';
$string['requires_validenrol'] = 'You have valid enrollement in <strong>{$a}</strong>';
$string['title'] = 'Enrolment method with valid option';
$string['valid'] = 'Active enrolment method with valid user enrolment';
