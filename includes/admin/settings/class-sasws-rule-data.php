<?php
/**
 * Rule Data Management for Subscribe & Save for Woo Subscriptions.
 *
 * Handles the processing and rendering of rule data for subscription plans,
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_Rule_Data' ) ) :

    /**
     * Class SASWS_Rule_Data
     *
     * Manages the retrieval and rendering of rule data for subscription plans,
     */
    class SASWS_Rule_Data {
        
        /**
         * Render rule data for subscription plans.
         *
         * Processes rule data, including product and user filters, and renders the
         * rule management interface using a WooCommerce template.
         */
        public function rule_data( $args ) {
            $fields         = $args[ 'fields' ];
            $plans          = $args[ 'plans' ];
            $selected_plan  = isset( $fields['sasws_selected_plan'] ) ? $fields['sasws_selected_plan'] : [];
            $product_filter = isset( $fields['product_filter'] ) ? $fields['product_filter'] : 'all_products';
            $user_filter    = isset( $fields['user_filter'] ) ? $fields['user_filter'] : 'all_users';
            $products       = isset( $fields['products'] ) ? $fields['products'] : [];
            $categories     = isset( $fields['categories'] ) ? $fields['categories'] : [];
            $user_roles     = isset( $fields['user_roles'] ) ? $fields['user_roles'] : [];
            $selected_users = isset( $fields['users'] ) ? $fields['users'] : [];
            $all_products   = wc_get_products( [ 'limit' => -1 ] );
            $all_categories = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
            $all_users      = get_users();
            $all_roles      = wp_roles()->get_names();

            $product_options = array(
                'all_products'       => 'All products',
                'include_products'   => 'Include products',
                'exclude_products'   => 'Exclude products',
                'include_categories' => 'Include categories',
                'exclude_categories' => 'Exclude categories',
            );

            $user_options = array(
                'all_users'          => 'All users',
                'include_users'      => 'Include users',
                'exclude_users'      => 'Exclude users',
                'include_user_roles' => 'Include user roles',
                'exclude_user_roles' => 'Exclude user roles',
            );

            // Pass variables to the template
            wc_get_template(
                'managefield/rule-data.php',
                array(
                    'fields'          => $fields,
                    'plans'           => $plans,
                    'selected_plan'   => $selected_plan,
                    'product_filter'  => $product_filter,
                    'user_filter'     => $user_filter,
                    'products'        => $products,
                    'categories'      => $categories,
                    'user_roles'      => $user_roles,
                    'selected_users'  => $selected_users,
                    'all_products'    => $all_products,
                    'all_categories'  => $all_categories,
                    'all_users'       => $all_users,
                    'all_roles'       => $all_roles,
                    'product_options' => $product_options,
                    'user_options'    => $user_options,
                ),
                'subscribe-and-save-for-woocommerce-subscription',
                SASWS_TEMPLATE_PATH
            );
        }
    }
endif;