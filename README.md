# Cloud Poodll Repository plugin for Moodle

The Cloud Poodll repository plugin for Moodle adds an AI image generation and editing tool, and an audio and video recorder, that are accessible from the HTML editor and file managers via the repository system.

The recorders need a [Poodll](https://poodll.com) subscription (Poodll Media, Poodll Languages, Poodll Essentials, or a Poodll free trial). Images can be generated with the same subscription, or with a Moodle AI subsystem provider such as OpenAI or Gemini.

Get a Poodll free trial at https://poodll.com/get-free-trial. Or if you just want to know what it costs: https://poodll.com/pricing

- **Plugin:** `repository_cloudpoodll` (repository)
- **Maintainer:** Justin Hunt, poodllsupport@gmail.com
- **Support:** https://support.poodll.com
- **Source and issues:** https://github.com/justinhunt/moodle-repository_cloudpoodll
- **License:** GNU GPL v3 or later

## Requirements

| | |
|---|---|
| Moodle | 4.3 to 5.3 |
| Audio and video recording | A Poodll API user and secret, a Moodle site on https, and a recent browser |
| Image generation | A Poodll API user and secret, or (Moodle 4.5 and later) a Moodle AI provider |
| Image editing | Poodll, Gemini, or OpenAI with GPT Image 2 or later (Moodle 5.0 and later) |

## Features
- Image Generation: Generate images from text prompts.
- Image Editing: Edit existing images from text prompts and an existing image.
- Audio Recording: Record audio, which is converted to MP3 and saved in Moodle.
- Video Recording: Record video, which is converted to MP4 and saved in Moodle.

The recorder is part of the plugin. No JavaScript is loaded from Cloud Poodll. Recordings are uploaded to Cloud Poodll, converted there, and then downloaded into Moodle. The cloud copy is deleted after one day.

## Installation
1. Clone the repository or download the plugin.
2. Place the `cloudpoodll` folder in the `repository` directory of your Moodle installation.
3. Navigate to the Site administration > Notifications page in Moodle to complete the installation.
4. Configure the plugin settings by going to Site administration > Plugins > Repositories > Manage Repositories. There set "Cloud Poodll" to "Enabled and Visible." This will take you to the settings page.
5. On the settings page enter your Poodll API credentials, and choose the API provider for images.
6. Three repository instances are created: "Cloud Poodll Image", "Cloud Poodll Audio" and "Cloud Poodll Video". You can set a recording time limit on the audio and video instances, or delete any you do not want, from the same settings page.

## Usage

- In the *HTML editor* click the "Add media" button. Choose the "Browse repositories" option and choose "Cloud Poodll Image", "Cloud Poodll Audio" or "Cloud Poodll Video" from the list of repositories.
- OR in the *File Manager* click the "+" icon to browse repositories and choose one of the Cloud Poodll repositories from the list.

Only the repositories that suit the file types allowed in that place are listed. For example, an image-only file manager does not list the audio and video recorders.

### Generating new images
1. Enter a prompt.
2. Select the type of image from the image options.
3. If there are other images already in the list, be sure to select "Do not use an existing image."
4. Click "Make Image."
5. It will take up to a minute and then the image will be presented.
6. Click to confirm you want to use it and add it to your content.

### Editing existing images
1. Select an existing image from the list of images.
2. Enter a prompt for how you want to edit the image.
3. Click "Make Image." (NB *The type of image is ignored when editing images*).
4. It will take up to a minute and then the edited image will be presented.
5. Click to confirm you want to use it and add it to your content.
6. Choose to "overwrite" the existing image or accept the renamed version to keep both images.

### Recording audio or video
1. Choose "Cloud Poodll Audio" or "Cloud Poodll Video".
2. Press record, and allow the browser to use your microphone (and camera). Or choose "Upload a file instead".
3. Stop the recording and play it back. Press "Use this recording", or record again.
4. Wait while it is uploaded and converted. Keep the file picker open.
5. The converted MP3 or MP4 is then presented. Click to confirm you want to use it and add it to your content.

Closing the file picker while recording stops the recording.

### Known limitations
- **No screen recording:** the video recorder records from a camera only.
- **Browser caching after an edit:** your browser may keep showing the old version of an edited image. Refresh the cache to see the change.
- **Maximum files in a file area:** if a file area already holds as many files as Moodle allows, the "+" icon (and so every repository) is not available.

## Privacy

The plugin itself stores no personal data. The files it makes are ordinary Moodle files.

- With Cloud Poodll: image prompts, images to edit, and recordings are sent to the Cloud Poodll service, along with a hash of the username. The browser uploads recordings straight to Cloud Poodll's Amazon S3 storage. They are deleted after one day.
- With a Moodle AI provider: image prompts and images to edit are sent to that provider.

## Support
Contact us via https://support.poodll.com if you need help.

## License

Copyright Justin Hunt / Poodll. Licensed under the [GNU GPL v3 or later](http://www.gnu.org/copyleft/gpl.html).
