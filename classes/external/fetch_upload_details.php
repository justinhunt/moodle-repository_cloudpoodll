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

namespace repository_cloudpoodll\external;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/repository/lib.php');

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use repository_cloudpoodll\constants;
use repository_cloudpoodll\localrecorder\upload_details;
use repository_cloudpoodll\utils;

/**
 * Fetch the upload URL for a recording that is about to be sent to Cloud Poodll.
 *
 * The recorder calls this when a recording is finished, so no Cloud Poodll token goes to the browser.
 *
 * @package    repository_cloudpoodll
 * @copyright  2026 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fetch_upload_details extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters() {
        return new external_function_parameters([
            'repositoryid' => new external_value(PARAM_INT, 'Repository instance id'),
            'contextid' => new external_value(PARAM_INT, 'Context the file picker was opened in'),
            'sourcemimetype' => new external_value(PARAM_TEXT, 'The mime type of the recorded file'),
        ]);
    }

    /**
     * Ask Cloud Poodll where to upload a recording, and where the converted file will appear.
     *
     * @param int $repositoryid
     * @param int $contextid
     * @param string $sourcemimetype
     * @return array
     */
    public static function execute($repositoryid, $contextid, $sourcemimetype) {
        global $CFG, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'repositoryid' => $repositoryid,
            'contextid' => $contextid,
            'sourcemimetype' => $sourcemimetype,
        ]);

        $context = \context::instance_by_id($params['contextid']);
        self::validate_context($context);
        $repository = \repository::get_repository_by_id($params['repositoryid'], $context);
        $repository->check_capability();
        if (
            !($repository instanceof \repository_cloudpoodll) || !$repository->is_recorder()
                || empty($repository->options['visible'])
        ) {
            throw new \moodle_exception('lr_cannotrecord', constants::M_COMPONENT);
        }

        $siteconfig = get_config(constants::M_SHORTNAME);
        $token = '';
        if (!empty($siteconfig->apiuser) && !empty($siteconfig->apisecret)) {
            $token = utils::fetch_token($siteconfig->apiuser, $siteconfig->apisecret);
        }

        $details = upload_details::fetch(utils::get_cloud_poodll_server(), $token, [
            // The media type comes from the repository instance, so the browser can not choose it.
            'mediatype' => $repository->get_mode(),
            'parent' => $CFG->wwwroot,
            'appid' => constants::M_COMPONENT,
            'owner' => hash('md5', $USER->username),
            'region' => !empty($siteconfig->awsregion) ? $siteconfig->awsregion : 'useast1',
            'expiredays' => constants::RECORDING_EXPIREDAYS,
            'transcribe' => 0,
            'subtitle' => 0,
            'language' => 'en-US',
            'vocab' => 'none',
            'sourcemimetype' => $params['sourcemimetype'],
        ]);

        if (!$details['success']) {
            throw new \moodle_exception('lr_uploaddetailsfailed', constants::M_COMPONENT, '', s($details['message']));
        }

        return [
            'posturl' => $details['posturl'],
            'mediaurl' => $details['mediaurl'],
        ];
    }

    /**
     * Return structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns() {
        return new external_single_structure([
            'posturl' => new external_value(PARAM_RAW, 'The presigned S3 URL to PUT the recording to'),
            'mediaurl' => new external_value(PARAM_URL, 'The URL the converted recording will appear at'),
        ]);
    }
}
