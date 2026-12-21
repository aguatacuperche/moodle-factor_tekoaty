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

/**
 * The classes of factor_oksigeniaaty, the old name of this factor until 21 December 2026, as aliases of the new ones,
 * for what still calls them while the plugins move to their teko names (shared/nombres-teko.md in hq).
 *
 * Remove with the rest of the double names.
 *
 * @package    factor_tekoaty
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$renamedclasses = [
    'factor_oksigeniaaty\\api' => 'factor_tekoaty\\api',
    'factor_oksigeniaaty\\external\\answer' => 'factor_tekoaty\\external\\answer',
    'factor_oksigeniaaty\\external\\enrol' => 'factor_tekoaty\\external\\enrol',
    'factor_oksigeniaaty\\factor' => 'factor_tekoaty\\factor',
    'factor_oksigeniaaty\\local\\accesses' => 'factor_tekoaty\\local\\accesses',
    'factor_oksigeniaaty\\local\\chats' => 'factor_tekoaty\\local\\chats',
    'factor_oksigeniaaty\\local\\commonmail' => 'factor_tekoaty\\local\\commonmail',
    'factor_oksigeniaaty\\local\\devices' => 'factor_tekoaty\\local\\devices',
    'factor_oksigeniaaty\\local\\familyhelp' => 'factor_tekoaty\\local\\familyhelp',
    'factor_oksigeniaaty\\local\\from_oksigenia' => 'factor_tekoaty\\local\\from_oksigenia',
    'factor_oksigeniaaty\\local\\reach' => 'factor_tekoaty\\local\\reach',
    'factor_oksigeniaaty\\local\\recovery' => 'factor_tekoaty\\local\\recovery',
    'factor_oksigeniaaty\\local\\request' => 'factor_tekoaty\\local\\request',
    'factor_oksigeniaaty\\local\\teko' => 'factor_tekoaty\\local\\teko',
    'factor_oksigeniaaty\\output\\approval' => 'factor_tekoaty\\output\\approval',
    'factor_oksigeniaaty\\output\\mobile' => 'factor_tekoaty\\output\\mobile',
    'factor_oksigeniaaty\\privacy\\provider' => 'factor_tekoaty\\privacy\\provider',
    'factor_oksigeniaaty\\task\\cleanup' => 'factor_tekoaty\\task\\cleanup',
];
