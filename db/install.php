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
 * The install of factor_tekoaty: on a site with factor_oksigeniaaty, its data passes to the new name.
 *
 * @package    factor_tekoaty
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Take the data of factor_oksigeniaaty, the old name of this factor until 21 December 2026, if the site has it: its
 * tables, settings and the rest (local\from_oksigenia), and each person's phones in tool_mfa, which keeps a factor by its
 * short name. Afterwards the old plugin is uninstalled.
 *
 * @return bool
 */
function xmldb_factor_tekoaty_install(): bool {
    global $DB;

    $moved = \factor_tekoaty\local\from_oksigenia::run(
        'factor_oksigeniaaty',
        'factor_tekoaty',
        __DIR__ . '/install.xml',
        ['/admin/tool/mfa/factor/oksigeniaaty/' => '/admin/tool/mfa/factor/tekoaty/']
    );
    if ($moved) {
        $dbman = $DB->get_manager();
        foreach (['tool_mfa', 'tool_mfa_secrets'] as $table) {
            if ($dbman->table_exists($table)) {
                $DB->set_field($table, 'factor', 'tekoaty', ['factor' => 'oksigeniaaty']);
            }
        }
        // The old factor, if its code is still on disk, has nobody left: off, so that sign-in never asks for it.
        set_config('enabled', 0, 'factor_oksigeniaaty');
    }

    return true;
}
