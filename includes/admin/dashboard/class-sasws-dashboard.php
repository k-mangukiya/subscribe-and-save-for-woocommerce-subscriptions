<?php
/**
 * SpiderWares Dashboard Class
 *
 * Handles the admin dashboard setup and related functionalities.
 *
 * @package SpiderWares
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_Dashboard' ) ) :

	/**
	 * Class SASWS_Dashboard
	 *
	 * Initializes the admin dashboard for SpiderWares.
	 */
	class SASWS_Dashboard {

		/**
		 * Constructor for SASWS_Dashboard class.
		 * Initializes the event handler.
		 */
		public function __construct() {
			$this->events_handler();
		}

		/**
		 * Initialize hooks for admin functionality.
		 */
		private function events_handler() {
			add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_scripts' ] );
			add_action( 'admin_menu', [ $this, 'admin_menu' ] );
		}

		/**
		 * Enqueue admin-specific styles for the dashboard.
		 */
		// Enqueue only CSS & JS files
		public function enqueue_admin_scripts() {
			wp_enqueue_style(
				'sasws-style',
				SASWS_URL . '/assets/css/sasws-style.css',
				[],
				SASWS_VERSION
			);
			wp_enqueue_script(
				'sasws-admin',
				SASWS_URL . '/assets/js/sasws-admin.js',
				array('jquery'),
				SASWS_VERSION,
				true
			);
			wp_enqueue_style(
				'sasws-select2-min.css',
				SASWS_URL . '/assets/css/sasws-select2-min.css',
				[],
				SASWS_VERSION
			);

			wp_enqueue_script(
				'sasws-select2-min.js',
				SASWS_URL . '/assets/js/sasws-select2-min.js',
				array('jquery'),
				SASWS_VERSION,
				true
			);

			wp_localize_script( 
				'sasws-admin', 
				'sasws_ajax_obj', 
				array(
					'nonce' => wp_create_nonce( 'sasws_nonce' ),
				)
			);

		}

		/**
		 * Add SpiderWares menu and submenu to the WordPress admin menu.
		 */
		public function admin_menu() {
			// Add the main menu page.
			add_menu_page(
				esc_html__( 'SpiderWares', 'subscribe-and-save-for-woocommerce-subscription' ),  // Page title.
                esc_html__( 'SpiderWares', 'subscribe-and-save-for-woocommerce-subscription' ),  // Menu title.
				'manage_options',                  // Capability required to access.
				'spiderwares',                     // Menu slug.
				[ $this, 'dashboard_callback' ],   // Callback function to render content.
				'data:image/svg+xml;base64,' . base64_encode( file_get_contents( SASWS_PATH . 'assets/img/spiderwares.svg' ) ), // Icon URL.
				29                                // Position in the menu.
			);

			// Add a submenu page under the main SpiderWares menu.
			add_submenu_page(
				esc_html__( 'spiderwares', 'subscribe-and-save-for-woocommerce-subscription' ),  // Parent slug.
				esc_html__( 'SpiderWares About', 'subscribe-and-save-for-woocommerce-subscription' ),  // Parent title.
				'About',      					   // Menu title.
				'manage_options',                  // Capability required to access.
				'spiderwares'                      // Menu slug.
			);
		}

		/**
		 * Callback function for rendering the dashboard content.
		 */
		public function dashboard_callback() {
			// Include the about page view file.
			require_once SASWS_PATH . 'includes/admin/dashboard/views/about.php';
		}
	}

	// Instantiate the SASWS_Dashboard class.
	new SASWS_Dashboard();
endif;
