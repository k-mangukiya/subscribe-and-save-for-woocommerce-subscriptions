<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * SpiderWares Frontend Class
 *
 * Handles the frontend setup and related functionalities.
 *
 * @package SpiderWares
 */

// Exit if accessed directly.

if ( ! class_exists( 'SASWS_Frontend' ) ) :

    /**
	 * Class SASWS_Frontend
	 *
	 * Initializes the frontend dashboard for SpiderWares.
	 */
    class SASWS_Frontend {

        public function __construct() {
            add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
        }

        /**
         * Enqueue frontend-specific styles for the dashboard.
         */
        // Enqueue only CSS & JS files
        public function enqueue_scripts() {
            wp_enqueue_script(
                'sasws-frontend',
                SASWS_URL . '/assets/js/sasws-frontend.js',
                array('jquery'),
                SASWS_VERSION,
                true
            );

            wp_enqueue_style(
                'sasws-frontend-style',
                SASWS_URL . '/assets/css/sasws-frontend-style.css',
                [],
                SASWS_VERSION
            );


            wp_localize_script( 
                'sasws-frontend',
                'sasws_ajax_obj', 
                array(
                    'ajax_url'              => admin_url( 'admin-ajax.php' ),
                    'nonce'                 => wp_create_nonce( 'sasws_nonce' ),
                    'selected_plan_id'      => WC()->session->get('sasws_plan_id', ''),
                    'selected_period'       => WC()->session->get('sasws_selected_period', ''),
                    'selected_interval'     => WC()->session->get('sasws_selected_interval', ''),
                    'selected_expiration'   => WC()->session->get('sasws_selected_expiration', ''),
                    'no_periods'            => esc_html__('No Periods available', 'subscribe-and-save-for-woocommerce-subscription'),
                    'never_expire'          => esc_html__('Never expire', 'subscribe-and-save-for-woocommerce-subscription')
                ) 
            );

        }
    }

    new SASWS_Frontend();

endif;
