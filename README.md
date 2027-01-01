# Amr – Video Player

A video player based on **HLS.js** & **Plyr.js** — plays HLS `.m3u8` streams anywhere via
shortcode, with speed and quality selection and support for encrypted HLS.

- **Plugin slug:** `amr-video-player`
- **Text domain:** `amr-video-player`
- **Version:** 0.1.0-beta
- **License:** GPL v2 or later

## Features

- Plays HLS (`.m3u8`) streams in any browser using HLS.js (native HLS where available).
- Plyr.js control skin, playback **speed** and **quality** selection.
- Support for **encrypted HLS**.
- Admin settings page for player defaults.

## Shortcode

```
[avp_video url="https://example.com/stream.m3u8" poster="https://example.com/poster.jpg" autoplay="no"]
```

| Attribute | Description |
| --- | --- |
| `url` | **Required.** The `.m3u8` stream URL |
| `poster` | Optional poster image URL |
| `autoplay` | `yes` / `true` / `1` to autoplay (muted, for browser autoplay policies) |

## Requirements

- WordPress 6.2 or newer
- PHP 7.4 or newer

## Installation

1. Copy the `amr-video-player` folder into `wp-content/plugins/`.
2. Activate **Amr - Video Player** from the WordPress **Plugins** screen.
3. Insert the `[avp_video]` shortcode where you want the player.

## License

GNU General Public License v2 or later.
