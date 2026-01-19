<?php
/**
 * Custom Post Type Registration for Subscribe & Save for Woo Subscriptions.
 *
 * Registers custom post types for "Plans" and "Rules" used in the plugin.
 *
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_CPT_Register' ) ) :

    
    /**
     * Class SASWS_CPT_Register
     *
     * Handles the registration of custom post types (Plans and Rules)
     * and modifies the title placeholder in the WordPress admin.
     */
    class SASWS_CPT_Register {

        /**
         * Hooks into WordPress actions and filters to register post types
         * and adjust title placeholders in the admin.
         */
        public function __construct() {
            add_action( 'init', [ $this, 'register_plan_post_type' ] );
            add_action( 'init', [ $this, 'register_rule_post_type' ] );
            add_filter( 'enter_title_here', [ $this, 'change_title_placeholder' ] );
        }
        
        /**
         * Register the "Subscribe Plan" custom post type.
         *
         * This post type is used to define subscription plans for WooCommerce.
         */
        public function register_plan_post_type() {
            $plan_labels = [
                'name'               => esc_html__( 'Plans', 'subscribe-and-save-for-woocommerce-subscription' ),
                'singular_name'      => esc_html__( 'Plan', 'subscribe-and-save-for-woocommerce-subscription' ),
                'menu_name'          => esc_html__( 'Plans', 'subscribe-and-save-for-woocommerce-subscription' ),
                'add_new_item'       => esc_html__( 'Add new subscribe plan', 'subscribe-and-save-for-woocommerce-subscription' ),
                'edit_item'          => esc_html__( 'Edit Plan', 'subscribe-and-save-for-woocommerce-subscription' ),
            ];

            $plan_args = [
                'labels'             => $plan_labels,
                'public'             => false,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'sasws-plans-rules',
                'show_in_admin_bar'  => false,
                'exclude_from_search'=> true,
                'capability_type'    => 'post',
                'has_archive'        => false,
                'hierarchical'       => false,
                'supports'           => [ 'title' ],
            ];

            register_post_type( 'subscribe_plan', $plan_args );
        }

        /**
         * Register the "Subscribe Rule" custom post type.
         *
         * This post type is used to define rules for subscription plans.
         */
        public function register_rule_post_type() {
            $rule_labels = [
                'name'               => esc_html__( 'Rules', 'subscribe-and-save-for-woocommerce-subscription' ),
                'singular_name'      => esc_html__( 'Rule', 'subscribe-and-save-for-woocommerce-subscription' ),
                'menu_name'          => esc_html__( 'Rules', 'subscribe-and-save-for-woocommerce-subscription' ),
                'add_new_item'       => esc_html__( 'Add new subscribe rule', 'subscribe-and-save-for-woocommerce-subscription' ),
                'edit_item'          => esc_html__( 'Edit Rule', 'subscribe-and-save-for-woocommerce-subscription' ),
            ];

            $rule_args = [
                'labels'             => $rule_labels,
                'public'             => false,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'sasws-plans-rules',
                'show_in_admin_bar'  => false,
                'exclude_from_search'=> true,
                'capability_type'    => 'post',
                'has_archive'        => false,
                'hierarchical'       => false,
                'supports'           => [ 'title' ],
            ];

            register_post_type( 'subscribe_rule', $rule_args );
        }

        /**
         * Change the title placeholder text in the admin.
         *
         * Updates the "Enter title here" placeholder for custom post types.
         *
         * @param string $title Default placeholder text.
         * @return string Modified placeholder text.
         */
        public function change_title_placeholder( $title ) {
            $screen = get_current_screen();
            if ( 'subscribe_plan' === $screen->post_type ) :
                $title = esc_html__( 'Plan Name', 'subscribe-and-save-for-woocommerce-subscription' );
            elseif ( 'subscribe_rule' === $screen->post_type ) :
                $title = esc_html__( 'Rule Name', 'subscribe-and-save-for-woocommerce-subscription' );
            endif;
            return $title;
        }

    }

endif;