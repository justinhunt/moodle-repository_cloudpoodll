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
 * Class utils
 *
 * @package    repository_cloudpoodll
 * @copyright  2025 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class utils {
    /**
     * Get the Cloud Poodll server URL, without a trailing slash.
     *
     * The repository type settings are stored under the type name (cloudpoodll), not the component.
     *
     * @return string
     */
    public static function get_cloud_poodll_server() {
        $server = get_config(constants::M_SHORTNAME, 'cloudpoodllserver');
        $server = trim((string) $server);
        if ($server === '') {
            $server = constants::M_DEFAULT_CLOUDPOODLL;
        }
        if (strpos($server, 'https://') !== 0 && strpos($server, 'http://') !== 0) {
            $server = 'https://' . $server;
        }
        return rtrim($server, '/');
    }

    /**
     * Fetch a URL with Moodle's curl class.
     *
     * @param string $url
     * @param array|bool $postdata parameters to send
     * @param bool $ispost send as a POST request
     * @return string the response body
     */
    public static function curl_fetch($url, $postdata = false, $ispost = false) {
        global $CFG;

        require_once($CFG->libdir . '/filelib.php');
        $curl = new \curl();

        if ($ispost) {
            $result = $curl->post($url, $postdata);
        } else {
            $result = $curl->get($url, $postdata);
        }
        return $result;
    }

    /**
     * Describe the subscription behind the credentials, for the settings page.
     *
     * This only reads the cached token, so that loading the settings page makes no call to Cloud Poodll.
     *
     * @param string $apiuser
     * @param string $apisecret
     * @return string HTML
     */
    public static function fetch_token_for_display($apiuser, $apisecret) {
        global $CFG;

        // First check that we have an API id and secret.
        $refresh = \html_writer::link(
            $CFG->wwwroot . '/repository/cloudpoodll/refreshtoken.php',
            get_string('refreshtoken', constants::M_COMPONENT)
        ) . '<br>';

        $message = '';
        $apiuser = self::super_trim($apiuser);
        $apisecret = self::super_trim($apisecret);
        if (empty($apiuser)) {
            $message .= get_string('noapiuser', constants::M_COMPONENT) . '<br>';
        }
        if (empty($apisecret)) {
            $message .= get_string('noapisecret', constants::M_COMPONENT);
        }

        if (!empty($message)) {
            return $refresh . $message;
        }

        // Fetch from cache and process the results and display.
        $cache = \cache::make_from_params(\cache_store::MODE_APPLICATION, constants::M_COMPONENT, 'token');
        $tokenobject = $cache->get('recentpoodlltoken');

        // With no token object the credentials were wrong, or nothing has been fetched yet.
        if (!($tokenobject)) {
            $message = get_string('notokenincache', constants::M_COMPONENT);
            // The token object is there but no good, so the credentials were wrong.
        } else if (!property_exists($tokenobject, 'token') || empty($tokenobject->token)) {
            $message = get_string('credentialsinvalid', constants::M_COMPONENT);
            // No subscriptions means a very old token, or something is wrong.
        } else if (!property_exists($tokenobject, 'subs')) {
            $message = get_string('nosubscriptions', constants::M_COMPONENT);
        }
        if (!empty($message)) {
            return $refresh . $message;
        }

        // We have enough information to display a report.
        foreach ($tokenobject->subs as $sub) {
            $sub->expiredate = date('d/m/Y', $sub->expiredate);
            $message .= get_string('displaysubs', constants::M_COMPONENT, $sub) . '<br>';
        }

        // Is the app authorised?
        if (
            in_array(constants::M_COMPONENT, $tokenobject->apps) &&
            self::is_site_registered($tokenobject->sites, true)
        ) {
            $message .= get_string('appauthorised', constants::M_COMPONENT) . '<br>';
        } else {
            $message .= get_string('appnotauthorised', constants::M_COMPONENT) . '<br>';
        }

        return $refresh . $message;
    }

    /**
     * Get a Cloud Poodll token, from the cache if it is still valid.
     *
     * @param string $apiuser
     * @param string $apisecret
     * @param bool $force fetch a new token even if the cached one is valid
     * @return string the token, or an empty string if it could not be fetched
     */
    public static function fetch_token($apiuser, $apisecret, $force = false) {

        $cache = \cache::make_from_params(\cache_store::MODE_APPLICATION, constants::M_COMPONENT, 'token');
        $tokenobject = $cache->get('recentpoodlltoken');
        $tokenuser = $cache->get('recentpoodlluser');
        $apiuser = self::super_trim($apiuser);
        $apisecret = self::super_trim($apisecret);

        // Use the cached token if it has not expired.
        if ($tokenobject && $tokenuser && $tokenuser == $apiuser && !$force) {
            if ($tokenobject->validuntil == 0 || $tokenobject->validuntil > time()) {
                return $tokenobject->token;
            }
        }

        // Request a new token.
        $tokenurl = self::get_cloud_poodll_server() . "/local/cpapi/poodlltoken.php";
        $postdata = [
            'username' => $apiuser,
            'password' => $apisecret,
            'service' => 'cloud_poodll',
        ];
        // Posted, so the secret is not part of the address and does not end up in server logs.
        $tokenresponse = self::curl_fetch($tokenurl, $postdata, true);
        if ($tokenresponse) {
            $respobject = json_decode($tokenresponse);
            if ($respobject && property_exists($respobject, 'token')) {
                $token = $respobject->token;
                // Store the expiry time, adjusted for the difference between the two server clocks.
                if ($respobject->validuntil) {
                    $validuntil = $respobject->validuntil - ($respobject->poodlltime - time());
                    // Refresh an hour early, to prevent any overlap.
                    $validuntil = $validuntil - (1 * HOURSECS);
                } else {
                    $validuntil = 0;
                }

                // Cache the token.
                $tokenobject = new \stdClass();
                $tokenobject->token = $token;
                $tokenobject->validuntil = $validuntil;
                $tokenobject->subs = false;
                $tokenobject->apps = false;
                $tokenobject->sites = false;
                if (property_exists($respobject, 'subs')) {
                    $tokenobject->subs = $respobject->subs;
                }
                if (property_exists($respobject, 'apps')) {
                    $tokenobject->apps = $respobject->apps;
                }
                if (property_exists($respobject, 'sites')) {
                    $tokenobject->sites = $respobject->sites;
                }
                if (property_exists($respobject, 'awsaccesssecret')) {
                    $tokenobject->awsaccesssecret = $respobject->awsaccesssecret;
                }
                if (property_exists($respobject, 'awsaccessid')) {
                    $tokenobject->awsaccessid = $respobject->awsaccessid;
                }

                $cache->set('recentpoodlltoken', $tokenobject);
                $cache->set('recentpoodlluser', $apiuser);
            } else {
                $token = '';
            }
        } else {
            $token = '';
        }
        return $token;
    }

    /**
     * Is this site's URL among those registered with the Poodll account?
     *
     * @param array $sites registered URLs
     * @param bool $wildcardok accept a wildcard subdomain
     * @return bool
     */
    public static function is_site_registered($sites, $wildcardok = true) {
        global $CFG;

        foreach ($sites as $site) {
            // Compare the parts of the wwwroot and the registered URL, in lower case.
            $thewwwroot = strtolower($CFG->wwwroot);
            $theregisteredurl = strtolower($site);
            $theregisteredurl = self::super_trim($theregisteredurl);

            // Add https:// to URLs that have no scheme.
            if (
                strpos($theregisteredurl, 'https://') !== 0 &&
                strpos($theregisteredurl, 'http://') !== 0
            ) {
                $theregisteredurl = 'https://' . $theregisteredurl;
            }

            // If either fails to parse, it is not a match.
            $wwwrootbits = parse_url($thewwwroot);
            $registeredbits = parse_url($theregisteredurl);
            if (!$wwwrootbits || !$registeredbits) {
                continue;
            }

            // The wildcard subdomain address, for example *.example.com.
            $wildcardsubdomainwwwroot = '';
            if (array_key_exists('host', $wwwrootbits)) {
                $wildcardparts = explode('.', $wwwrootbits['host']);
                $wildcardparts[0] = '*';
                $wildcardsubdomainwwwroot = implode('.', $wildcardparts);
            } else {
                continue;
            }

            // Match either the exact domain or the wildcard domain.
            if (array_key_exists('host', $registeredbits)) {
                if ($registeredbits['host'] === $wwwrootbits['host']) {
                    return true;
                } else if (($registeredbits['host'] === $wildcardsubdomainwwwroot) && $wildcardok) {
                    return true;
                } else {
                    continue;
                }
            } else {
                return false;
            }
        }
        return false;
    }

    /**
     * Check the token and what it gives access to.
     *
     * @param string $token
     * @return string an error message, or an empty string if all is well
     */
    public static function fetch_token_error($token) {
        global $CFG;

        // Check the token was issued.
        if (empty($token)) {
            $message = get_string(
                'novalidcredentials',
                constants::M_COMPONENT,
                $CFG->wwwroot . constants::M_PLUGINSETTINGS
            );
            return $message;
        }

        // Fetch from cache and process the results and display.
        $cache = \cache::make_from_params(\cache_store::MODE_APPLICATION, constants::M_COMPONENT, 'token');
        $tokenobject = $cache->get('recentpoodlltoken');

        // There should be a token object by now, but fail gracefully if not.
        if (!($tokenobject)) {
            $message = get_string('notokenincache', constants::M_COMPONENT);
            return $message;
        }

        // The token object is there but no good, so the credentials were wrong.
        if (!property_exists($tokenobject, 'token') || empty($tokenobject->token)) {
            $message = get_string('credentialsinvalid', constants::M_COMPONENT);
            return $message;
        }
        // Check there is a subscription.
        if (!property_exists($tokenobject, 'subs')) {
            $message = get_string('nosubscriptions', constants::M_COMPONENT);
            return $message;
        }
        // Is app authorised?
        if (!property_exists($tokenobject, 'apps') || !in_array(constants::M_COMPONENT, $tokenobject->apps)) {
            $message = get_string('appnotauthorised', constants::M_COMPONENT);
            return $message;
        }

        // An empty string means there is no error.
        return '';
    }

    /**
     * The AWS regions a Poodll account can use.
     *
     * @return array region => label
     */
    public static function get_region_options() {
        return [
            "useast1" => get_string("useast1", constants::M_COMPONENT),
            "tokyo" => get_string("tokyo", constants::M_COMPONENT),
            "sydney" => get_string("sydney", constants::M_COMPONENT),
            "dublin" => get_string("dublin", constants::M_COMPONENT),
            "ottawa" => get_string("ottawa", constants::M_COMPONENT),
            "frankfurt" => get_string("frankfurt", constants::M_COMPONENT),
            "london" => get_string("london", constants::M_COMPONENT),
            "saopaulo" => get_string("saopaulo", constants::M_COMPONENT),
            "singapore" => get_string("singapore", constants::M_COMPONENT),
            "mumbai" => get_string("mumbai", constants::M_COMPONENT),
            "capetown" => get_string("capetown", constants::M_COMPONENT),
            "bahrain" => get_string("bahrain", constants::M_COMPONENT),
            "ningxia" => get_string("ningxia", constants::M_COMPONENT),
        ];
    }


    /**
     * Trim a value that may be null.
     *
     * @param string|null $str
     * @return string
     */
    public static function super_trim($str) {
        if ($str == null) {
            return '';
        } else {
            $str = trim($str);
            return $str;
        }
    }




    /**
     * Is this URL a converted recording in one of the Poodll output buckets?
     *
     * The URL comes back from the browser, so only fetch it if it points at a Poodll bucket.
     * Both virtual-hosted (bucket.s3.region.amazonaws.com) and path-style (s3-region.amazonaws.com/bucket)
     * URLs are used, depending on the region.
     *
     * @param string $url
     * @return bool
     */
    public static function is_poodll_media_url($url) {
        $bits = parse_url((string) $url);
        if (!$bits || ($bits['scheme'] ?? '') !== 'https' || empty($bits['host']) || empty($bits['path'])) {
            return false;
        }
        if (isset($bits['user']) || isset($bits['pass']) || isset($bits['port'])) {
            return false;
        }
        $host = strtolower($bits['host']);
        $bucket = 'poodll-(audio|video)processing-out[a-z0-9-]*';
        $s3 = 's3[a-z0-9.-]*\.amazonaws\.com(\.cn)?';
        if (preg_match('/^' . $bucket . '\.' . $s3 . '$/', $host)) {
            return true;
        }
        if (preg_match('/^' . $s3 . '$/', $host) && preg_match('#^/' . $bucket . '/#', $bits['path'])) {
            return true;
        }
        return false;
    }

    /**
     * Create a system level repository instance for each mode that does not have one yet.
     *
     * Called when the repository type is enabled, and on upgrade from the image-only version.
     *
     * @return void
     */
    public static function create_default_instances() {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/repository/lib.php');

        $type = $DB->get_record('repository', ['type' => constants::M_SHORTNAME]);
        if (!$type) {
            return;
        }

        $existingmodes = [];
        $instances = $DB->get_records('repository_instances', ['typeid' => $type->id]);
        foreach ($instances as $instance) {
            $mode = $DB->get_field(
                'repository_instance_config',
                'value',
                ['instanceid' => $instance->id, 'name' => 'mode']
            );
            if ($mode === false || $mode === null || $mode === '') {
                // Instances from before recording was added are image generators.
                $mode = constants::MODE_IMAGE;
                $DB->delete_records('repository_instance_config', ['instanceid' => $instance->id, 'name' => 'mode']);
                $DB->insert_record(
                    'repository_instance_config',
                    (object) ['instanceid' => $instance->id, 'name' => 'mode', 'value' => $mode]
                );
            }
            $existingmodes[$mode] = true;
        }

        $defaults = [
            constants::MODE_IMAGE,
            constants::MODE_AUDIO,
            constants::MODE_VIDEO,
        ];
        foreach ($defaults as $mode) {
            if (isset($existingmodes[$mode])) {
                continue;
            }
            $options = [
                'mode' => $mode,
                'timelimit' => 0,
                'name' => get_string('instancename_' . $mode, constants::M_COMPONENT),
            ];
            \repository::static_function(
                constants::M_SHORTNAME,
                'create',
                constants::M_SHORTNAME,
                0,
                \context_system::instance(),
                $options
            );
        }
        \cache::make('core', 'repositories')->purge();
    }
}
