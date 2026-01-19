<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS' ) ) :

    /**
     * Main SASWS Class
     *
     * @class SASWS
     * @version 1.0.0
     */
    final class SASWS {

        /**
         * The single instance of the class.
         *
         * @var SASWS
         */
        protected static $instance = null;

        /**
         * Constructor for the class.
         */
        public function __construct() {
            $this->event_handler();
            $this->includes();
        }
        
        /**
         * Initialize hooks and filters.
         */
        private function event_handler() {
            // Hook to install the plugin after plugins are loaded
            add_action( 'plugins_loaded', array( $this, 'sasws_install' ), 11 );
            add_action( 'sasws_init', array( $this, 'includes' ), 11 );
        }

        /**
         * Set default plugin settings on activation
         */
        public static function activate() {
            if ( ! get_option( 'sasws_settings' ) ) :
                update_option( 'sasws_settings', array( 'enable' => '1' ) );
            endif;
        }

        /**
         * Main SASWS Instance.
         *
         * Ensures only one instance of SASWS is loaded or can be loaded.
         *
         * @static
         * @return SASWS - Main instance.
         */
        public static function instance() {
            if ( is_null( self::$instance ) ) :
                self::$instance = new self();
                do_action( 'sasws_plugin_loaded' );
            endif;
            return self::$instance;
        }

        /**
         * Function to display admin notice if WooCommerce is not active.
         */
        public function woocommerce_admin_notice() {
            ?>
            <div class="error">
                <p><?php esc_html_e( 'Subscribe and Save for Woo Subscriptions is active, but WooCommerce is not installed or activated. Please install and activate WooCommerce to use this plugin.', 'subscribe-and-save-for-woocommerce-subscription' ); ?></p>
            </div>
            <?php
        }

        /**
         * Display notice if WooCommerce Subscriptions is not active.
         */
        public function wcs_admin_notice() {
            ?>
            <div class="error">
                <p><?php esc_html_e( 'Subscribe and Save for Woo Subscriptions is active, but the required WooCommerce Subscriptions plugin is missing or inactive. Please activate WooCommerce Subscriptions to enable subscription features.', 'subscribe-and-save-for-woocommerce-subscription' ); ?></p>
            </div>
            <?php
        }

        /**
         * Function to initialize the plugin after WooCommerce is loaded.
         */
        public function sasws_install() {
            if ( ! function_exists( 'WC' ) ) :
                add_action( 'admin_notices', array( $this, 'woocommerce_admin_notice' ) );
            elseif ( ! class_exists( 'WC_Subscriptions' ) ) :
                add_action( 'admin_notices', array( $this, 'wcs_admin_notice' ) );
            else :
                do_action( 'sasws_init' );
            endif;
        }


        /**
         * Include required files.
         *
         * @access private
         */
        public function includes() {
           
            if( is_admin() ) :
                $this->includes_admin(  );
            else :
                $this->includes_public();
            endif;
            require_once SASWS_PATH . 'includes/frontend/class-sasws-display.php';
        }
        
        /**
         * Include Admin required files.
         *
         * @access private
         */
        public function includes_admin() {
            require_once SASWS_PATH . 'includes/class-sasws-install.php'; 
            require_once SASWS_PATH . 'includes/admin/dashboard/class-sasws-dashboard.php';
            require_once SASWS_PATH . 'includes/admin/settings/class-sasws-rule-data.php';

            // if WooCommerce Subscriptions is active
            if ( class_exists( 'WC_Subscriptions' ) ) :
                require_once SASWS_PATH . 'includes/admin/settings/class-sasws-cpt.php';
                require_once SASWS_PATH . 'includes/admin/settings/class-sasws-data-field.php';
                require_once SASWS_PATH . 'includes/admin/settings/class-sasws-admin.php'; 
            endif;
        }

        
        /**
         * Include Public required files.
         *
         * @access private
         */
        public function includes_public() {
            require_once SASWS_PATH . 'includes/frontend/class-sasws-frontend.php';
        }
        
    }

endif;
