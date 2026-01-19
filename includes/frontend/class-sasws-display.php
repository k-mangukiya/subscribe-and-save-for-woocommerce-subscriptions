<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_Rule_Display' ) ) :

    class SASWS_Rule_Display {

        public function __construct() {
            /**
             * Include and instantiate cart and product classes
             */
            require_once SASWS_PATH . 'includes/frontend/subscription/class-sasws-cart-display.php';
            require_once SASWS_PATH . 'includes/frontend/subscription/class-sasws-product-display.php';
            require_once SASWS_PATH . 'includes/admin/settings/class-sasws-data-field.php';
            
            new SASWS_Cart_Display();
            new SASWS_Product_Display();
            new SASWS_Data_Fields();
        }

        /**
         * Get all active subscription rules.
         */
        public static function get_active_rules() {
            $all_rules = get_posts([
                'post_type'      => 'subscribe_rule',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ]);

            $active_rules = array_filter( $all_rules, function( $rule ) {
                return get_post_meta( $rule->ID, 'sasws_rule_status', true ) === 'active';
            });

            return $active_rules;
        }

        /**
         * Get all active subscription plans.
         */
        public static function get_active_plans() {
            $all_plans = get_posts([
                'post_type'      => 'subscribe_plan',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ]);

            $active_plans = array_filter( $all_plans, function( $plan ) {
                return get_post_meta( $plan->ID, 'sasws_plan_status', true ) === 'active';
            });

            return $active_plans;
        }

        /**
         * Determine if the current user matches rule filters.
         */
        public static function user_rule( $rule, $user ) {
            $user_filter     = get_post_meta( $rule->ID, 'user_filter', true ) ?: 'all_users';
            $rule_users      = get_post_meta( $rule->ID, 'users', true ) ?: [];
            $rule_user_roles = get_post_meta( $rule->ID, 'user_roles', true ) ?: [];
            $user_id         = $user->ID;
            $user_roles      = is_user_logged_in() ? (array) $user->roles : [];

            switch ( $user_filter ) :
                case 'all_users':
                    return true;
                case 'include_users':
                    return in_array( $user_id, $rule_users );
                case 'exclude_users':
                    return ! in_array( $user_id, $rule_users );
                case 'include_user_roles':
                    return (bool) array_intersect( $user_roles, $rule_user_roles );
                case 'exclude_user_roles':
                    return empty( array_intersect( $user_roles, $rule_user_roles ) );
                default:
                    return true;
            endswitch;
        }

        /**
         * Check if rule applies to current product based on product or category.
         */
        public static function product_rule( $rule, $product_id, $product_cats ) {
            $product_filter  = get_post_meta( $rule->ID, 'product_filter', true ) ?: 'all_products';
            $rule_products   = get_post_meta( $rule->ID, 'products', true ) ?: [];
            $rule_categories = get_post_meta( $rule->ID, 'categories', true ) ?: [];

            switch ( $product_filter ) :
                case 'include_products':
                    if ( in_array( $product_id, $rule_products ) ) :
                        return [ 'priority' => 5 ];
                    endif;
                    break;
                case 'include_categories':
                    if ( array_intersect( $rule_categories, $product_cats ) ) :
                        return [ 'priority' => 4 ];
                    endif;
                    break;
                case 'exclude_products':
                    if ( ! in_array( $product_id, $rule_products ) ) :
                        return [ 'priority' => 3 ];
                    endif;
                    break;
                case 'exclude_categories':
                    if ( empty( array_intersect( $rule_categories, $product_cats ) ) ) :
                        return [ 'priority' => 2 ];
                    endif;
                    break;
                case 'all_products':
                    return [ 'priority' => 1 ];
            endswitch;

            return [ 'priority' => 0 ];
        }
    }

    new SASWS_Rule_Display();

endif;