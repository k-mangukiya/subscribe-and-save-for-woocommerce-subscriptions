<?php
/**
 * Plugin Name:       Subscribe and Save for WooCommerce Subscription
 * Description:       Sell products and services with recurring payments in your WooCommerce store. Offer discounts on subscriptions and boost customer loyalty with seamless, AJAX-powered add-to-cart functionality. Fully compatible with WooCommerce Subscriptions.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.4
 * Author:            kamngukiya
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins:  woocommerce
 * Text Domain:       subscribe-and-save-for-woocommerce-subscription
 *
 * @package subscribe-and-save-for-woocommerce-subscription
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'SASWS_FILE' ) ) :
    define( 'SASWS_FILE', __FILE__ ); // Define the plugin file path.
endif;

if ( ! defined( 'SASWS_BASENAME' ) ) :
    define( 'SASWS_BASENAME', plugin_basename( SASWS_FILE ) ); // Define the plugin basename.
endif;

if ( ! defined( 'SASWS_VERSION' ) ) :
    define( 'SASWS_VERSION', '1.0.0' ); // Define the plugin version.
endif;

if ( ! defined( 'SASWS_PATH' ) ) :
    define( 'SASWS_PATH', plugin_dir_path( __FILE__ ) ); // Define the plugin directory path.
endif;

if ( ! defined( 'SASWS_TEMPLATE_PATH' ) ) :
    define( 'SASWS_TEMPLATE_PATH', SASWS_PATH . '/templates/' ); // Define the plugin directory path.
endif;

if ( ! defined( 'SASWS_URL' ) ) :
    define( 'SASWS_URL', plugin_dir_url( __FILE__ ) ); // Define the plugin directory URL.
endif;

if ( ! defined( 'SASWS_REVIEWS' ) ) :
    define( 'SASWS_REVIEWS', '#' ); // Define the plugin directory URL.
endif;

if ( ! defined( 'SASWS_CHANGELOG' ) ) :
    define( 'SASWS_CHANGELOG', '#' ); // Define the plugin directory URL.
endif;

if ( ! defined( 'SASWS_DISCUSSION' ) ) :
    define( 'SASWS_DISCUSSION', '#' ); // Define the plugin directory URL.
endif;

if ( ! defined( 'SASWS_UPGRADE_URL' ) ) :
    define( 'SASWS_UPGRADE_URL', '#' ); // Define the upgrade URL.
endif;

// Include main plugin class
if ( ! class_exists( 'SASWS', false ) ) :   
    require_once SASWS_PATH . 'includes/class-sasws.php';
endif;

// Init plugin
register_activation_hook( __FILE__, array( 'SASWS_install', 'install' ) );

SASWS::instance();