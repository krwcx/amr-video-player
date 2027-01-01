<?php

/**
 * Register all actions and filters for the plugin
 *
 * @link       https://brainwave.agency
 * @since      1.0.0
 *
 * @package    Avp
 * @subpackage Avp/includes
 */

class Avp_Shortcodes {

    public function __construct() {
        add_shortcode('avp_video', array($this, 'avp_video_shortcode'));
    }

    public function avp_video_shortcode($atts, $content = null) {
        // Define attributes with default values
        $atts = shortcode_atts(array(
            'url'      => '',
            'poster'   => '',
            'autoplay' => '', // Expected values: yes, true, etc.
        ), $atts, 'avp_video');

        // If no URL is provided, show an error message
        if (empty($atts['url'])) {
            return '<p style="color: red;">Error: No video URL provided.</p>';
        }

        // Build additional attributes for the <video> element:
        $posterAttr = !empty($atts['poster']) ? 'poster="' . esc_url($atts['poster']) . '"' : '';
        // For autoplay to work reliably (especially in Chrome) it's best to set muted as well.
        $autoplayAttr = ( !empty($atts['autoplay']) && in_array(strtolower($atts['autoplay']), ['yes', 'true', '1']) )
                        ? 'autoplay muted' : '';

        // Return the video element with the additional attributes.
        return '
        <div class="avp-video-wrapper">
            <video id="avp-video-player" class="avp-player" controls crossorigin playsinline ' 
                . $posterAttr . ' ' . $autoplayAttr . '>
                <source src="' . esc_url($atts['url']) . '" type="application/x-mpegURL">
            </video>
        </div>';
    }
}
