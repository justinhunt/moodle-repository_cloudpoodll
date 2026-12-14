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

/**
 * Runs the recorder on the recorder page and hands the converted recording to the file picker.
 *
 * The recorder page is in an iframe inside the file picker's search form. The recorder uploads the
 * recording to Cloud Poodll and waits until it is converted to MP3/MP4. Then this module puts its URL
 * in the file picker's search field and submits the search form, and the repository's search()
 * downloads the file into the draft area.
 *
 * @module     repository_cloudpoodll/recorder
 * @copyright  2025 Justin Hunt <justin@poodll.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {init as startRecorder} from 'repository_cloudpoodll/localrecorder/skin_123';
import Notification from 'core/notification';
import {getString} from 'core/str';

/**
 * Put the recording URL in the file picker's search field and submit the search form.
 *
 * The file picker's page is on the same site, so this page can reach it directly.
 *
 * @param {string} mediaurl
 * @returns {boolean} false if the file picker could not be found
 */
const submitToFilePicker = (mediaurl) => {
    const frame = window.frameElement;
    const form = frame ? frame.closest('form') : null;
    const input = form ? form.querySelector('input[name="s"]') : null;
    if (!input) {
        return false;
    }
    input.value = mediaurl;
    // The file picker listens for the submit event and sends the search itself.
    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
    } else {
        form.dispatchEvent(new Event('submit', {bubbles: true, cancelable: true}));
    }
    return true;
};

/**
 * Make the iframe as tall as the recorder, which changes size as it is used.
 *
 * @param {HTMLElement} root the recorder
 */
const fitFrame = (root) => {
    const frame = window.frameElement;
    if (!frame || !window.ResizeObserver) {
        return;
    }
    new ResizeObserver(() => {
        const bottom = root.getBoundingClientRect().bottom + window.scrollY;
        frame.style.height = Math.ceil(bottom + 8) + 'px';
    }).observe(root);
};

/**
 * Closing the file picker only hides it, so turn the microphone and camera off when that happens.
 *
 * @param {object} recorder
 */
const watchHidden = (recorder) => {
    const frame = window.frameElement;
    if (!frame) {
        return;
    }
    setInterval(() => {
        const hidden = !frame.getClientRects().length || window.parent.getComputedStyle(frame).visibility === 'hidden';
        if (hidden && recorder.recorder.stream) {
            recorder.interrupt();
        }
    }, 1000);
};

/**
 * Start the recorder.
 *
 * @param {object} config the local recorder's settings
 */
export const init = async(config) => {
    const root = document.getElementById(config.rootid);
    root.addEventListener('localrecorder', async(e) => {
        if (e.detail.type === 'ready' && !submitToFilePicker(e.detail.mediaurl)) {
            Notification.alert('', await getString('recordingnofilepicker', 'repository_cloudpoodll'));
        }
    });
    fitFrame(root);
    const recorder = await startRecorder(config);
    if (recorder) {
        watchHidden(recorder);
    }
};
