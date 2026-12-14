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
 * Web service definitions for repository_cloudpoodll.
 *
 * @package    repository_cloudpoodll
 * @copyright  2025 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'repository_cloudpoodll_fetch_upload_details' => [
        'classname' => 'repository_cloudpoodll\external\fetch_upload_details',
        'methodname' => 'execute',
        'description' => 'Fetch the upload URL for a recording that is about to be sent to Cloud Poodll.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'repository/cloudpoodll:view',
    ],
];
