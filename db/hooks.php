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
 * Hook callbacks of the factor.
 *
 * @package    factor_tekoaty
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    // The answer from Telegram or WhatsApp, when Marandu is installed; without it the hook does not exist and these lines
    // do nothing. With both names while Marandu moves to local_tekomarandu (shared/nombres-teko.md in hq); the callback
    // takes each answer once.
    [
        'hook' => '\local_tekomarandu\hook\answer_received',
        'callback' => '\factor_tekoaty\local\chats::answer_received',
    ],
    [
        'hook' => '\local_oksigeniamarandu\hook\answer_received',
        'callback' => '\factor_tekoaty\local\chats::answer_received',
    ],
];
