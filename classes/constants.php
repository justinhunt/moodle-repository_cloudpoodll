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
 * Class constants
 *
 * @package    repository_cloudpoodll
 * @copyright  2025 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class constants {
    /** @var string The component name. */
    const M_COMPONENT = 'repository_cloudpoodll';

    /** @var string The repository type name. Type settings are stored in config_plugins under it. */
    const M_SHORTNAME = 'cloudpoodll';

    /** @var string The Cloud Poodll server used when none is configured. */
    const M_DEFAULT_CLOUDPOODLL = 'cloud.poodll.com';

    /** @var int The API provider setting value that means Cloud Poodll rather than a Moodle AI provider. */
    const CLOUDPOODLL_OPTION = -1;

    /** @var string Where the admin enters the Poodll API credentials (the repository type settings page). */
    const M_PLUGINSETTINGS = '/admin/repository.php?action=edit&repos=cloudpoodll';

    /** @var string Repository instance mode: generate images. Each instance has one mode. */
    const MODE_IMAGE = 'image';
    /** @var string Repository instance mode: record audio. */
    const MODE_AUDIO = 'audio';
    /** @var string Repository instance mode: record video. */
    const MODE_VIDEO = 'video';

    /** @var int Recordings are only staged in the cloud for conversion, then downloaded, so keep them a day. */
    const RECORDING_EXPIREDAYS = 1;
}
