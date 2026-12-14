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
 * Upgrade steps for repository_cloudpoodll.
 *
 * @package    repository_cloudpoodll
 * @copyright  2025 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade repository_cloudpoodll.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_repository_cloudpoodll_upgrade($oldversion) {
    global $DB;

    if ($oldversion < 2026101600) {
        // Existing instances become image instances, and audio and video recording instances are added.
        \repository_cloudpoodll\utils::create_default_instances();
        upgrade_plugin_savepoint(true, 2026101600, 'repository', 'cloudpoodll');
    }

    if ($oldversion < 2026110500) {
        // OpenAI shuts off GPT Image 1.5 on 1 December 2026. Move sites that chose it to the default.
        if (get_config('cloudpoodll', 'openaieditmodel') === 'gpt-image-1.5') {
            set_config('openaieditmodel', 'gpt-image-2.5-flare', 'cloudpoodll');
        }
        upgrade_plugin_savepoint(true, 2026110500, 'repository', 'cloudpoodll');
    }

    if ($oldversion < 2026121401) {
        // The recorder has one look now, so instances no longer have a recorder skin setting.
        $instances = 'SELECT i.id
                        FROM {repository_instances} i
                        JOIN {repository} r ON r.id = i.typeid
                       WHERE r.type = :type';
        $DB->delete_records_select(
            'repository_instance_config',
            "name = :name AND instanceid IN ($instances)",
            ['name' => 'recorderskin', 'type' => 'cloudpoodll']
        );
        upgrade_plugin_savepoint(true, 2026121401, 'repository', 'cloudpoodll');
    }

    return true;
}
