<?php
class Avp_Settings {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

		/**
	 * The settings key of the plugin.
	 */
	private static $setting_key = 'avp_settings';

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	public function add_plugin_setting_link( $links ) {
		$settings_link = sprintf('<a href="%s">%s</a>', esc_attr('options-general.php?page=avp-settings'), esc_html__('Settings', 'amr-video-player'));
    $links[] = $settings_link;
    return $links;
	}

	public function add_plugin_setting_page() {
		add_options_page(
      esc_html__( 'Setting will be here...', 'amr-video-player' ),
      esc_html__( 'AVP Settings', 'amr-video-player' ),
			'manage_options',
      'avp-settings',
      array( $this, 'render_plugin_setting_page' )
		);
	}

	public function render_plugin_setting_page() {
		?>
    <div class="wrap">
      <p>Not implemented yet...</p>
    </div>
    <?php
	}

	public function save_options() {

	}

}