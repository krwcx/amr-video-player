<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://brainwave.agency>
 * @since      1.0.0
 *
 * @package    Avp
 * @subpackage Avp/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Avp
 * @subpackage Avp/public
 * @author     Amr Ali <amr@brainwave.agency>
 */
class Avp_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Count how many times a function has been run.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private $counter;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->counter = 0;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site when shortcode is present.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		global $post;
	
		if ( isset($post->post_content) && has_shortcode($post->post_content, 'avp_video') ) {
			wp_enqueue_style( 'plyr', plugin_dir_url( __FILE__ ) . 'css/plyr.css' );
			wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/avp.css', array(), $this->version, 'all' );
		}
	}

	/**
	 * Register the JavaScript for the public-facing side of the site  when shortcode is present.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		global $post;
	
		if ( isset($post->post_content) && has_shortcode($post->post_content, 'avp_video') ) {
			wp_enqueue_script( 'plyr', plugin_dir_url( __FILE__ ) . 'js/plyr.js', array(), false, true );
			wp_localize_script( 'plyr', 'avp', array( 'publicDir' => plugin_dir_url( __FILE__ ) ) );
			
			wp_enqueue_script( 'hls-js', plugin_dir_url( __FILE__ ) . 'js/hls.js', array( 'jquery', 'plyr' ), false, true );
			wp_localize_script( 'hls-js', 'avp', array( 'publicDir' => plugin_dir_url( __FILE__ ) ) );
			
			wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/avp.js', array( 'jquery', 'hls-js' ), $this->version, true );
		}
	}

}
