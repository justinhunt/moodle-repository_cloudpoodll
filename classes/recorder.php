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

namespace repository_cloudpoodll;

/**
 * Cloud Poodll audio and video recording for the repository.
 *
 * Recordings are uploaded to Cloud Poodll and converted to MP3/MP4 there. They are kept in the
 * cloud for one day only: once converted, the file is downloaded into the user's draft area.
 *
 * @package    repository_cloudpoodll
 * @copyright  2025 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class recorder {
    /** @var string audio or video */
    protected $mode;

    /** @var int recording time limit in seconds, 0 for none */
    protected $timelimit;

    /**
     * Constructor.
     *
     * @param string $mode constants::MODE_AUDIO or constants::MODE_VIDEO
     * @param int $timelimit time limit in seconds
     */
    public function __construct($mode, $timelimit = 0) {
        $this->mode = $mode === constants::MODE_VIDEO ? constants::MODE_VIDEO : constants::MODE_AUDIO;
        $this->timelimit = (int) $timelimit;
    }

    /**
     * The settings of the local recorder, for the JavaScript on the recorder page.
     *
     * @param string $rootid id of the element to put the recorder in
     * @param int $repositoryid repository instance id
     * @param int $contextid context the file picker was opened in
     * @return array
     */
    public function get_recorder_config($rootid, $repositoryid, $contextid) {
        return [
            'rootid' => $rootid,
            'component' => constants::M_COMPONENT,
            'wsfunction' => constants::M_COMPONENT . '_fetch_upload_details',
            'wsargs' => ['repositoryid' => (int) $repositoryid, 'contextid' => (int) $contextid],
            'mediatype' => $this->mode,
            'timelimit' => $this->timelimit,
            'allowpause' => true,
            'allowupload' => true,
            // The user checks the recording before it is uploaded.
            'asktouse' => true,
            'noaudiofilters' => false,
            // The file picker needs the converted file itself, not just its URL.
            'waitforfile' => true,
        ];
    }

    /**
     * The file extension of a converted recording.
     *
     * @return string
     */
    public function get_extension() {
        return $this->mode === constants::MODE_VIDEO ? 'mp4' : 'mp3';
    }

    /**
     * Download a converted recording from Cloud Poodll into a new draft area.
     *
     * @param string $mediaurl URL of the converted recording
     * @return array|false draftitemid, filename and drafturl, or false on failure
     */
    public function download_to_draft($mediaurl) {
        global $CFG, $USER;
        require_once($CFG->libdir . '/filelib.php');

        if (!utils::is_poodll_media_url($mediaurl)) {
            return false;
        }

        $extension = $this->get_extension();
        $urlpath = parse_url($mediaurl, PHP_URL_PATH);
        if (strtolower(pathinfo($urlpath, PATHINFO_EXTENSION)) !== $extension) {
            return false;
        }

        $tempdir = make_request_directory();
        $temppath = $tempdir . '/recording.' . $extension;
        $curl = new \curl();
        $result = $curl->download_one($mediaurl, null, ['filepath' => $temppath, 'timeout' => 300]);
        $info = $curl->get_info();
        if (
            $result !== true || empty($info['http_code']) || (int) $info['http_code'] !== 200
                || !file_exists($temppath) || filesize($temppath) === 0
        ) {
            return false;
        }

        $draftitemid = file_get_unused_draft_itemid();
        $filename = $this->mode . '_' . date('Ymd_His') . '.' . $extension;
        $filerecord = [
            'contextid' => \context_user::instance($USER->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $draftitemid,
            'filepath' => '/',
            'filename' => $filename,
        ];
        try {
            get_file_storage()->create_file_from_pathname($filerecord, $temppath);
        } catch (\moodle_exception $e) {
            return false;
        }

        return [
            'draftitemid' => $draftitemid,
            'filename' => $filename,
            'drafturl' => \moodle_url::make_draftfile_url($draftitemid, '/', $filename)->out(false),
        ];
    }
}
