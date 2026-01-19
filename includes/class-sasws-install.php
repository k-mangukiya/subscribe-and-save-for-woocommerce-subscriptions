<?php

/**
 * Installation related functions and actions.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_install' ) ) :

    /**
     * SASWS_install Class
     *
     * Handles installation processes like creating database tables,
     * setting up roles, and creating necessary pages on plugin activation.
     */
    class SASWS_install {

        /**
         * Hook into WordPress actions and filters.
         */
        public static function init() {
            // Correct filter: plugin_action_links_{plugin_basename}
            add_filter( 'plugin_action_links_' . plugin_basename( SASWS_FILE ), array( __CLASS__, 'plugin_action_links' ) );
        }

        /**
         * Install plugin.
         */
        public static function install() {
            if ( ! is_blog_installed() ) :
                return;
            endif;
        }

        /**
         * Add plugin action links.
         *
         * @param array $links Array of action links.
         * @return array Modified array of action links.
         */
        public static function plugin_action_links( $links ) {
            $action_links = array(
                'settings' => sprintf(
                    '<a href="%s" aria-label="%s">%s</a>',
                    admin_url( 'admin.php?page=spiderwares-sasws' ),
                    esc_attr__( 'Settings', 'subscribe-and-save-for-woocommerce-subscription' ),
                    esc_html__( 'Settings', 'subscribe-and-save-for-woocommerce-subscription' )
                ),
            );
            return array_merge( $action_links, $links );
        }
    }

    // Initialize the installation process
    SASWS_install::init();

endif;