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

$string['any'] = 'Inscription attachée (état quelconque)';
$string['description'] = 'Seuls les étudiants inscrits selon cette modalité d\'inscription peuvent accéder au contenu (avec option de validité).';
$string['enabled'] = 'Inscription active attachée';
$string['error_selectactiveenrol'] = 'Vous devez choisir une modalité d\'inscription.';
$string['error_selectstate'] = 'Vous devez choisir un état déclencheur.';
$string['missing'] = '(Modalité d\'inscription manquante)';
$string['pluginname'] = 'Restriction par inscription avec critère de validité';
$string['privacy:metadata'] = 'La condition de disponibilité par inscription valide ne stocke pas de données personnelles.';
$string['requires_enabledenrol'] = 'Vous disposez d\'une inscription <strong>{$a}</strong> active';
$string['requires_enrol'] = 'Vous disposez d\'une inscription <strong>{$a}</strong>';
$string['requires_notenabledenrol'] = 'Vous ne disposez d\'une inscription <strong>{$a}</strong> active';
$string['requires_notenrol'] = 'Vous ne disposez pas d\'une inscription <strong>{$a}</strong>';
$string['requires_notvalidenrol'] = 'Vous ne disposez pas d\'une inscription <strong>{$a}</strong> valide';
$string['requires_validenrol'] = 'Vous disposez d\'une inscription <strong>{$a}</strong> valide';
$string['title'] = 'Modalité d\'inscription avec option de validité';
$string['valid'] = 'Inscription active attachée et valide';
