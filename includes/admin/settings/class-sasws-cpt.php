<?php
/**
 * Custom Post Type Loader
 *
 * This file loads and initializes all custom post type related classes
 * for the Subscribe and Save for Woo Subscriptions plugin.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_CPT' ) ) :

    /**
     * Main CPT Loader Class
     *
     * Loads and initializes all classes responsible for
     * registering CPTs, managing admin interfaces, and handling custom tables.
     */
    class SASWS_CPT {

         /**
         * Constructor.
         *
         * Includes required class files and initializes them.
         */
        public function __construct() {
            require_once SASWS_PATH . 'includes/admin/settings/cpt-admin/class-cpt-register.php';
            require_once SASWS_PATH . 'includes/admin/settings/cpt-admin/class-admin-management.php';
            require_once SASWS_PATH . 'includes/admin/settings/cpt-admin/class-plan-rules-table.php';

            // Initialize the classes.
            new SASWS_CPT_Register();
            new SASWS_CPT_Admin_Management();
            new SASWS_CPT_Custom_Table();
        }
    }

    // Initialize the CPT loader.
    new SASWS_CPT();

endif;