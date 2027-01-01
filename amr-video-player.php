<?php
/**
 * Plugin Name: Amr - Video Player
 * Description: A Video Player Based on HLS.js & Plyr.js - Plays HLS m3u8 streams anywhere via shortcode - Supports Encrypted HLS With Speed & Quality Selection.
 * Author: krwcx
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Version: 0.1.0-beta
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: amr-video-player
 * Domain Path: /languages
 */


// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}


define( 'AVP_BASENAME', plugin_basename(__FILE__) );

define( 'AVP_VERSION', '1.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-avp-activator.php
 */
function avp_activate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-avp-activator.php';
	Avp_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-avp-deactivator.php
 */
function avp_deactivate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-avp-deactivator.php';
	Avp_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'avp_activate' );
register_deactivation_hook( __FILE__, 'avp_deactivate' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-avp.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function avp_run() {

	$plugin = new Avp();
	$plugin->run();

}
avp_run();

