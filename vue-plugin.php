<?php
/**
 * Plugin Name: Vue Plugin
 * Description: A WordPress plugin with Vue.js admin dashboard using Tailwind CSS
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text domain: vue-plugin
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'VUE_PLUGIN_VERSION', '1.0.0' );
define( 'VUE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'VUE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'VUE_PLUGIN_TEXT_DOMAIN', 'vue-plugin' );

class VuePlugin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			'Vue Dashboard',
			'Vue Dashboard',
			'manage_options',
			'vue-dashboard',
			array( $this, 'render_admin_page' ),
			'dashicons-admin-generic',
			30
		);
	}

	/**
	 * Enqueue admin scripts and styles
	 */
	public function enqueue_admin_scripts( $hook ) {
		// Only load on our plugin page
		if ( $hook !== 'toplevel_page_vue-dashboard' ) {
			return;
		}

		$js_path  = VUE_PLUGIN_DIR . 'dist/js/admin.js';
		$css_path = VUE_PLUGIN_DIR . 'dist/css/admin.css';

		// Use filemtime for cache busting
		$js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : VUE_PLUGIN_VERSION;
		$css_ver = file_exists( $css_path ) ? filemtime( $css_path ) : VUE_PLUGIN_VERSION;

		wp_enqueue_script(
			'vue-dashboard',
			plugins_url( 'dist/js/admin.js', __FILE__ ),
			array( 'jquery' ),
			$js_ver,
			true // in_footer
		);

		wp_enqueue_style(
			'vue-dashboard',
			plugins_url( 'dist/css/admin.css', __FILE__ ),
			array(),
			$css_ver
		);

		// Localize script with WordPress data
		wp_localize_script(
			'vue-dashboard',
			'vuePluginData',
			array(
				'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
				'nonce'       => wp_create_nonce( 'vue_plugin_nonce' ),
				'restUrl'     => rest_url(),
				'restNonce'   => wp_create_nonce( 'wp_rest' ),
				'pluginUrl'   => VUE_PLUGIN_URL,
				'currentUser' => wp_get_current_user(),
				'strings'     => array(
					'loading' => __( 'Loading...', VUE_PLUGIN_TEXT_DOMAIN ),
					'error'   => __( 'Error occurred', VUE_PLUGIN_TEXT_DOMAIN ),
					'success' => __( 'Success!', VUE_PLUGIN_TEXT_DOMAIN ),
					'save'    => __( 'Save', VUE_PLUGIN_TEXT_DOMAIN ),
					'cancel'  => __( 'Cancel', VUE_PLUGIN_TEXT_DOMAIN ),
				),
			)
		);
	}

	/**
	 * Render admin page
	 */
	public function render_admin_page() {
		?>
		<div class="wrap">
			<div id="vue-app"></div>
		</div>
		<?php
	}
}

// Initialize the plugin
new VuePlugin();

// Activation hook
register_activation_hook( __FILE__, 'vue_plugin_activate' );
function vue_plugin_activate() {
	// Create default options
	add_option( 'vue_plugin_data', '' );
}

// Deactivation hook
register_deactivation_hook( __FILE__, 'vue_plugin_deactivate' );
function vue_plugin_deactivate() {
	// Clean up if needed
}
