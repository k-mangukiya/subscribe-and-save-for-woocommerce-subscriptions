<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_Admin' ) ) :

    final class SASWS_Admin {

        protected static $instance = null;

        public function __construct() {
            $this->event_handler();
        }
        
        private function event_handler() {
            add_action( 'admin_init', [ $this, 'register_settings' ] );
            add_action( 'admin_menu', [ $this, 'admin_menu' ] );
        }

        public function register_settings() {
            // Register plugin settings with sanitization
            register_setting( 'sasws_settings', 'sasws_settings', array( $this, 'sanitize_settings' ) );
        }

        public function sanitize_settings( $input ) {
            $sanitized = array();
            
            // Get existing settings to preserve non-submitted fields
            $existing = get_option( 'sasws_settings', array() );

            // Sanitize all input fields
            foreach ( $input as $key => $value ) :
                if ( is_array( $value ) ) :
                    $sanitized[ $key ] = array_map( 'sanitize_text_field', $value );
                else :
                    $sanitized[ $key ] = sanitize_text_field( $value );
                endif;
            endforeach;

            // Merge sanitized values with existing ones
            $setting = array_merge( $existing, $sanitized );

            return $setting;
        }

        public function admin_menu() {
            add_submenu_page( 
                'spiderwares', 
                esc_html__( 'SpiderWares Subscribe and Save', 'subscribe-and-save-for-woocommerce-subscription' ), 
                esc_html__( 'Subscribe and Save', 'subscribe-and-save-for-woocommerce-subscription' ), 
                'manage_options', 
                'spiderwares-sasws', 
                [ $this, 'admin_menu_content' ] 
            );

        }

        public function admin_menu_content() {
            // Get current active tab (default: general).
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general';

            // Get current rule type (default: product).
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $rule_type = isset( $_GET['rule_type'] ) ? sanitize_key( $_GET['rule_type'] ) : 'product';

            require_once SASWS_PATH . 'includes/admin/views/subscribe-and-save-menu.php';
        }
    }

    new SASWS_Admin();
endif;
