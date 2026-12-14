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
 * Strings for repository_cloudpoodll.
 *
 * @package    repository_cloudpoodll
 * @copyright  2025
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apiprovider'] = 'API provider';
$string['apiprovider_help'] = 'Choose which API provider generates and edits images. Audio and video recording always use Poodll, so enter your Poodll API user and secret whichever you choose.';
$string['apisecret'] = 'Poodll API Secret';
$string['apisecret_help'] = 'The Poodll API secret. See <a href="https://support.poodll.com/support/solutions/articles/19000083076-cloud-poodll-api-secret">here</a> for more details.';
$string['apiuser'] = 'Poodll API User';
$string['apiuser_help'] = 'The Poodll account username that authorises Poodll on this site.';
$string['appauthorised'] = "CloudPoodll repository is authorised for this site.";
$string['appnotauthorised'] = "CloudPoodll repository is NOT authorised for this site.";
$string['awsregion'] = 'AWS Region';
$string['awsregion_help'] = 'The AWS region where your Poodll account is configured.';
$string['bahrain'] = 'Bahrain';
$string['cap:view'] = 'Use the Cloud Poodll repository';
$string['capetown'] = 'Capetown, South Africa';
$string['cloudpoodll:view'] = 'Use the Cloud Poodll repository';
$string['cloudpoodllserver'] = 'Cloud Poodll Server';
$string['cloudpoodllserver_help'] = 'The server to use for Cloud Poodll. Only change this if Poodll has provided a different one.';
$string['configplugin'] = 'Cloud Poodll configuration';
$string['credentialsinvalid'] = "The API user and secret entered could not be used to get access. Please check them.";
$string['displaysubs'] = '{$a->subscriptionname} : expires {$a->expiredate}';
$string['dublin'] = 'Dublin, Ireland';
$string['enterprompt'] = 'Enter a prompt...';
$string['expiredays'] = 'Days to keep file';
$string['frankfurt'] = 'Frankfurt, Germany';
$string['geminieditmodel'] = 'Gemini image editing model';
$string['geminieditmodel_help'] = 'The Gemini (Nano Banana) model used when editing images with the Gemini AI provider.';
$string['imagepreview'] = 'Image preview';
$string['imagetype'] = 'Image type';
$string['imagetype_3drender'] = '3D render';
$string['imagetype_cartoon'] = 'Cartoon';
$string['imagetype_digitalpainting'] = 'Digital painting';
$string['imagetype_flatvectorillustration'] = 'Flat vector illustration';
$string['imagetype_infographic'] = 'Infographic';
$string['imagetype_linedrawing'] = 'Line drawing';
$string['imagetype_photorealistic'] = 'Photorealistic';
$string['instancename_audio'] = 'Cloud Poodll Audio';
$string['instancename_image'] = 'Cloud Poodll Image';
$string['instancename_video'] = 'Cloud Poodll Video';
$string['london'] = 'London, U.K';
// localrecorder:start
// The local recorder strings. They are the same in every Poodll plugin with the local recorder,
// and are copied from assignsubmission_cloudpoodll. Change them there, not here.
$string['lr_cannotrecord'] = 'You can not record here right now.';
$string['lr_uploaddetailsfailed'] = 'Cloud Poodll could not prepare the upload: {$a}';
$string['lr_blockedaudio'] = 'Your microphone is blocked';
$string['lr_blockedhelp'] = 'Click the icon at the left of the address bar, choose Allow, then try again.';
$string['lr_blockednowaudio'] = 'Your microphone is blocked. Click the icon at the left of the address bar and choose Allow.';
$string['lr_blockednowvideo'] = 'Your camera or microphone is blocked. Click the icon at the left of the address bar and choose Allow.';
$string['lr_blockedvideo'] = 'Your camera or microphone is blocked';
$string['lr_camera'] = 'Camera';
$string['lr_cancel'] = 'Cancel';
$string['lr_cancelled'] = 'Recording cancelled.';
$string['lr_chooseallow'] = 'Choose Allow in the box your browser shows.';
$string['lr_deviceerror'] = 'The recording could not start';
$string['lr_deviceerrorhelp'] = 'Another app may be using your microphone or camera. Close it, then try again.';
$string['lr_discardq'] = 'Delete this recording and record a new one?';
$string['lr_getready'] = 'Get ready';
$string['lr_keep'] = 'Keep it';
$string['lr_keepwaiting'] = 'Keep waiting';
$string['lr_limit'] = 'Limit {$a}';
$string['lr_microphone'] = 'Microphone';
$string['lr_nolimit'] = 'No time limit';
$string['lr_notfoundaudio'] = 'No microphone was found';
$string['lr_notfoundhelp'] = 'Connect one, then try again.';
$string['lr_notfoundvideo'] = 'No camera was found';
$string['lr_nosecure'] = 'Recording needs a secure (https) site';
$string['lr_nosecurehelp'] = 'This page was opened with http. Browsers only allow the microphone and camera on https pages. Ask your Moodle administrator.';
$string['lr_nosupport'] = 'This browser can not record';
$string['lr_nosupporthelp'] = 'Use a recent version of Chrome, Edge, Firefox or Safari.';
$string['lr_pause'] = 'Pause';
$string['lr_paused'] = 'Paused';
$string['lr_pauseplayback'] = 'Pause playback';
$string['lr_play'] = 'Play your recording';
$string['lr_position'] = 'Playback position';
$string['lr_preparingaudio'] = 'Preparing your recording';
$string['lr_preparingfile'] = 'Preparing your file';
$string['lr_preparinghelp'] = 'This takes a short time. You do not need to wait.';
$string['lr_preparingvideo'] = 'Preparing your video';
$string['lr_preparingwait'] = 'This takes a short time. Please wait until it is ready.';
$string['lr_readyaudio'] = 'Your recording is ready';
$string['lr_readyfile'] = 'Your file is ready';
$string['lr_readyvideo'] = 'Your video is ready';
$string['lr_readywhenyouare'] = 'Ready when you are.';
$string['lr_recordagain'] = 'Record again';
$string['lr_recorder'] = 'Recorder';
$string['lr_recordercontrols'] = 'Recording controls';
$string['lr_recording'] = 'Recording';
$string['lr_replace'] = 'Replace';
$string['lr_replaceq'] = 'Replace it with a new one?';
$string['lr_resume'] = 'Resume';
$string['lr_startover'] = 'Start over';
$string['lr_startrecording'] = 'Start recording';
$string['lr_startsin'] = 'Recording starts in {$a} seconds.';
$string['lr_stepcheck'] = 'Check';
$string['lr_stepdone'] = '(done)';
$string['lr_steprecord'] = 'Record';
$string['lr_stepsave'] = 'Save';
$string['lr_stillpreparing'] = 'It is still being prepared. You do not need to wait.';
$string['lr_stop'] = 'Stop recording';
$string['lr_stoppedcheck'] = 'Recording stopped. Play it back, then use it or record again.';
$string['lr_takinglong'] = 'This is taking longer than usual';
$string['lr_takinglonghelp'] = 'It is not ready yet. You can keep waiting, or start over.';
$string['lr_timeup'] = 'Time limit reached.';
$string['lr_tryagain'] = 'Try again';
$string['lr_uploaded'] = 'Uploaded. Preparing it now.';
$string['lr_uploadfailed'] = 'The upload did not finish';
$string['lr_uploadfailedhelp'] = 'Your recording is still here. Check your internet connection, then try again.';
$string['lr_uploadinstead'] = 'Upload a file instead';
$string['lr_uploading'] = 'Uploading';
$string['lr_uploadprogress'] = 'Upload progress';
$string['lr_usethisaudio'] = 'Use this recording';
$string['lr_usethisvideo'] = 'Use this video';
$string['lr_waitingaudio'] = 'Waiting for your microphone';
$string['lr_waitingvideo'] = 'Waiting for your camera and microphone';
$string['lr_willaskaudio'] = 'Your browser will ask to use your microphone.';
$string['lr_willaskvideo'] = 'Your browser will ask to use your camera and microphone.';
$string['lr_wrongfileaudio'] = 'Choose an audio file.';
$string['lr_wrongfilevideo'] = 'Choose a video file.';
// localrecorder:end
$string['makeimage'] = 'Make image';
$string['mode'] = 'Mode';
$string['mode_audio'] = 'Record audio';
$string['mode_help'] = 'What this repository does: generate and edit images from text prompts, or record audio (MP3) or video (MP4).';
$string['mode_image'] = 'Generate images';
$string['mode_video'] = 'Record video';
$string['mumbai'] = 'Mumbai, India';
$string['ningxia'] = 'Ningxia, China';
$string['noapisecret'] = "No API secret entered. CloudPoodll repository  will not work correctly.";
$string['noapiuser'] = "No API user entered. CloudPoodll repository  will not work correctly.";
$string['nocredentials'] = 'API user and secret not entered. Please enter them on <a href="{$a}">the settings page.</a> You can get them from <a href="https://poodll.com/member">Poodll.com.</a>';
$string['noimagelabel'] = 'Do not use an existing image';
$string['noimagesmessage'] = 'No images have been added yet.';
$string['nosubscriptions'] = "There is no current subscription for this site/plugin.";
$string['notokenincache'] = "Refresh to see license information. Contact Poodll support if there is a problem.";
$string['novalidcredentials'] = 'API user and secret were rejected and could not gain access. Please check them on <a href="{$a}">the settings page.</a> You can get them from <a href="https://poodll.com/member">Poodll.com.</a>';
$string['openaieditmodel'] = 'OpenAI image editing model';
$string['openaieditmodel_help'] = 'The GPT Image model used when editing images with the OpenAI AI provider. Image generation still uses the model set on the OpenAI provider.';
$string['ottawa'] = 'Ottawa, Canada';
$string['pluginname'] = 'Cloud Poodll';
$string['pluginname_help'] = 'Generate images from text prompts, or record audio and video, and insert them directly via the file picker.';
$string['privacy:metadata:cloudpoodll'] = 'Image prompts, images and recordings are sent to Cloud Poodll for processing. Recordings are deleted from Cloud Poodll after one day.';
$string['privacy:metadata:cloudpoodll:media'] = 'Images to edit, and audio and video recordings to convert.';
$string['privacy:metadata:cloudpoodll:owner'] = 'A hash of the username, used to identify who made the request.';
$string['privacy:metadata:cloudpoodll:prompt'] = 'The text prompt used to generate or edit an image.';
$string['privacy:metadata:core_ai'] = 'If a Moodle AI provider is chosen, image prompts and images to edit are sent to it through the AI subsystem.';
$string['promptplaceholder'] = 'Enter an image description.';
$string['promptplaceholdercanedit'] = 'Enter an image description (generate) or describe changes to the selected image (modify).';
$string['provider:cloudpoodll'] = 'Cloud poodll';
$string['recordingnofilepicker'] = 'The recording is ready, but the file picker could not be found. Please close it and try again.';
$string['refreshtoken'] = "Refresh license information";
$string['saopaulo'] = 'Sao Paulo, Brazil';
$string['selectimage'] = 'Select image';
$string['singapore'] = 'Singapore';
$string['submitbutton'] = 'Make Image';
$string['sydney'] = 'Sydney, Australia';
$string['timelimit'] = 'Recording time limit';
$string['timelimit_help'] = 'The longest recording allowed. Set to 0 for no limit.';
$string['timelimitnegative'] = 'The time limit cannot be negative.';
$string['tokyo'] = 'Tokyo, Japan';
$string['useast1'] = 'US East';
