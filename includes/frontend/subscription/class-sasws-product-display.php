<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_Product_Display' ) ) :

    /**
     * Class SASWS_Product_Display
     *
     * Manages the display and application of subscription-related features for
     * WooCommerce products, including custom pricing, rule descriptions, and subscription options.
     */
    class SASWS_Product_Display {

        /**
         * Initializes hooks for managing product display, custom pricing, and subscription options.
         */
        public function __construct() {
            add_action( 'woocommerce_before_add_to_cart_form', [ $this, 'display_product_description' ], 20 );
            add_action( 'woocommerce_after_shop_loop_item_title', [ $this, 'display_product_description' ], 15 );
            add_action( 'woocommerce_before_add_to_cart_form', [ $this, 'display_product_subscription' ], 25 );
            add_filter( 'woocommerce_add_cart_item_data', [$this, 'set_custom_price'], 10, 2 );
        }

        /**
         * Set custom price and signup fee for cart items.
         *
         * Processes POST data to apply custom pricing and signup fees to cart items
         */
        public function set_custom_price( $cart_item_data, $product_id ) {
            $nonce = isset( $_POST['sasws_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['sasws_nonce'] ) ) : '';
            if ( ! $nonce || ! wp_verify_nonce( $nonce, 'sasws_nonce' ) ) :
                return $cart_item_data; 
            endif;

            // Process POST data if nonce is valid
            if ( ! empty( $_POST['sasws_selected_price'] ) ) :
                $custom_price = floatval( wp_unslash( $_POST['sasws_selected_price'] ) );
                $signup_fee = ! empty( $_POST['sasws_signup_fee'] ) ? floatval( wp_unslash( $_POST['sasws_signup_fee'] ) ) : 0;
                $discount = ! empty( $_POST['sasws_discount'] ) ? floatval( wp_unslash( $_POST['sasws_discount'] ) ) : 0;

                if ( $signup_fee > 0 && ! ( isset( $_POST['sasws_trial_duration'] ) 
                    && floatval( wp_unslash( $_POST['sasws_trial_duration'] ) ) > 0 
                    && ! empty( $_POST['sasws_trial_period'] ) ) ) :
                    $custom_price += $signup_fee;
                    $cart_item_data['sasws_signup_fee'] = $signup_fee;
                endif;

                $cart_item_data['sasws_custom_price'] = $custom_price;
                $cart_item_data['sasws_discount'] = $discount;
                $cart_item_data['sasws_subscription_data'] = array(
                    'from_single_product' => true, 
                );
            else :
                $cart_item_data['sasws_subscription_data'] = array(
                    'from_single_product' => false, 
                );
            endif;

            return $cart_item_data;
        }

        /**
         * Display product rule descriptions.
         *
         * Outputs the description of the highest-priority applicable product rule
         * on product pages and shop loops.
         */
        public function display_product_description() {
            global $product;

            $product_id     = $product->get_id();
            $product_cats   = wp_get_post_terms( $product_id, 'product_cat', [ 'fields' => 'ids' ] );
            $rules          = SASWS_Rule_Display::get_active_rules();
            $current_user   = wp_get_current_user();
            $product_rule   = null;
            $priority       = -1;

            foreach ( $rules as $rule ) :
                $rule_id     = $rule->ID;
                $description = get_post_meta( $rule_id, 'rule_description', true );
                $rule_type   = get_post_meta( $rule_id, 'sasws_rule_type', true );

                if ( empty( $description ) || $rule_type !== 'product' ) continue;
                if ( ! SASWS_Rule_Display::user_rule( $rule, $current_user ) ) continue;

                $result = SASWS_Rule_Display::product_rule( $rule, $product_id, $product_cats );

                if ( isset( $result['priority'] ) && $result['priority'] > $priority ) :
                    $product_rule = $rule;
                    $priority     = $result['priority'];
                endif;
            endforeach;

            if ( $product_rule && $priority > 0 ) :
                $description = get_post_meta( $product_rule->ID, 'rule_description', true );
                echo wp_kses_post( $description ); 
            endif;
        }

        /**
         * Display subscription options for a product.
         *
         * Renders the subscription plan selection interface on the product page
         * based on applicable rules and settings.
         */
        public function display_product_subscription() {
            global $product;

            $product_id   = $product->get_id();
            $product_cats = wp_get_post_terms( $product_id, 'product_cat', ['fields' => 'ids'] );
            $current_user = wp_get_current_user();
            $settings     = get_option( 'sasws_settings', [] );

            $rules           = SASWS_Rule_Display::get_active_rules();
            $general_options = SASWS_Data_Fields::general_Options();
            $label_options   = SASWS_Data_Fields::label_Options();
            $plan_options    = SASWS_Data_Fields::plan_options();

            $option_type         = 'product';
            $billing_options_id  = 'sasws_billing_options_' . esc_attr( $product_id );
            $billing_plan_name   = 'sasws_plan_select_' . esc_attr( $product_id );
            $billing_period_name = 'sasws_' . esc_attr( $product_id );
            $default_option      = isset( $settings['default_product_subscribe'] ) ? $settings['default_product_subscribe'] : '';
            $subscribe           = isset( $settings['product_subscribe'] ) ? $settings['product_subscribe'] : '';
            $purchase_label      = isset( $settings['purchase_label'] ) ? $settings['purchase_label'] : '';
            $subscribe_label     = isset( $settings['subscribe_label'] ) ? $settings['subscribe_label'] : '';
            $billing_plan_label  = isset( $settings['billing_plan_label'] ) ? $settings['billing_plan_label'] : '';
            $billing_discount_label = isset( $settings['billing_discount_label'] ) ? $settings['billing_discount_label'] : '';
            $billing_interval_label = isset( $settings['billing_interval_label'] ) ? $settings['billing_interval_label'] : '';
            $billing_period_label   = isset( $settings['billing_period_label'] ) ? $settings['billing_period_label'] : '';
            $billing_expire_label   = isset( $settings['billing_expire_label'] ) ? $settings['billing_expire_label'] : '';

            if ( $subscribe === 'no' ) return;

            $product_obj   = wc_get_product( $product_id );
            $product_price = wc_get_price_to_display( $product_obj );
            $currency      = get_woocommerce_currency_symbol();
            $product_rule  = null;
            $priority      = -1;
            $plans         = [];
            $periods       = []; 
            $expire        = [];
            $interval      = [];

            $interval_fields = isset( $plan_options['subscription_interval_length']['fields'] ) ? $plan_options['subscription_interval_length']['fields'] : [];

            $all_periods = [];
            foreach ( $interval_fields as $key => $field ) :
                if ( isset( $field['options'][ $key ] ) ) :
                    $all_periods[ $key ] = $field['options'][ $key ];
                endif;
                if ( strpos( $key, '_expire_min' ) !== false ) :
                    $expire[ $key ] = isset( $field['options'] ) ? $field['options'] : [];
                endif;
                if ( strpos( $key, '_min' ) !== false && strpos( $key, '_max' ) === false ) :
                    $interval[ $key ] = isset( $field['options'] ) ? $field['options'] : [];
                endif;
            endforeach;

            foreach ( $rules as $rule ) :
                $rule_type = get_post_meta( $rule->ID, 'sasws_rule_type', true );
                if ( $rule_type !== 'product' ) continue;
                if ( ! SASWS_Rule_Display::user_rule( $rule, $current_user ) ) continue;

                $result = SASWS_Rule_Display::product_rule( $rule, $product_id, $product_cats );

                if ( isset( $result['priority'] ) && $result['priority'] > $priority ) :
                    $product_rule = $rule;
                    $priority = $result['priority'];
                endif;
            endforeach;

            if ( ! $product_rule || $priority <= 0 ) return;

            $selected_plan_id = get_post_meta( $product_rule->ID, 'sasws_selected_plan', true );
            $selected_plan_id = is_array( $selected_plan_id ) ? $selected_plan_id : [];

            if ( ! empty( $selected_plan_id ) ) :
                $raw_plans = get_posts([
                    'post_type'      => 'subscribe_plan',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                    'post__in'       => array_map( 'intval', $selected_plan_id ),
                    'meta_query'     => [
                        [
                            'key'     => 'sasws_plan_status',
                            'value'   => 'active',
                            'compare' => '=',
                        ],
                    ],
                ]);

                foreach ( $raw_plans as $plan ) :
                    $discount = floatval( get_post_meta( $plan->ID, 'discount', true ) );
                    $label_text = $discount > 0 ? str_replace('{subscribe_discount}', $discount, $billing_discount_label) : '';
                    $discounted_price = $discount > 0 ? $product_price - ($product_price * $discount / 100) : $product_price;
                    $price_text = wc_price($discounted_price);

                    // Fetch free trial data
                    $trial_duration = floatval( get_post_meta( $plan->ID, 'trial_duration', true ) );
                    $trial_period = get_post_meta( $plan->ID, 'trial_period', true );

                    $plan->discount      = $discount;
                    $plan->label_text    = $label_text;
                    $plan->price_text    = $price_text;
                    $plan->plan_type     = get_post_meta( $plan->ID, 'plan_type', true );
                    $plan->interval_freq = get_post_meta( $plan->ID, 'interval_freq', true );
                    $plan->interval_unit = get_post_meta( $plan->ID, 'interval_period_unit', true );
                    $plan->expire_option = get_post_meta( $plan->ID, 'expire_option', true );
                    $plan->trial_duration = $trial_duration;
                    $plan->trial_period = $trial_period;

                    // Set plan-specific available periods
                    $plan_periods = [];
                    foreach ( array_keys( $all_periods ) as $period ) :
                        $is_enabled = get_post_meta( $plan->ID, "sasws_{$period}_enabled", true );
                        if ( $is_enabled === '1' && isset( $all_periods[$period] ) ) :
                            $plan_periods[$period] = $all_periods[$period];
                        endif;
                    endforeach;
                    $plan->periods = $plan_periods;

                    $plans[] = $plan;
                endforeach;
            endif;

            wc_get_template(
                'managefield/frontend.php',
                array(
                    'product_id'               => $product_id,
                    'purchase_label'           => $purchase_label,
                    'subscribe_label'          => $subscribe_label,
                    'billing_plan_label'       => $billing_plan_label,
                    'billing_discount_label'   => $billing_discount_label,
                    'billing_interval_label'   => $billing_interval_label,
                    'billing_period_label'     => $billing_period_label,
                    'billing_expire_label'     => $billing_expire_label,
                    'plans'                    => $plans,
                    'product_price'            => $product_price,
                    'currency'                 => $currency,
                    'periods'                  => $periods,
                    'interval'                 => $interval,
                    'expire'                   => $expire,
                    'option_type'              => $option_type,
                    'billing_options_id'       => $billing_options_id,
                    'billing_plan_name'        => $billing_plan_name,
                    'billing_period_name'      => $billing_period_name,
                    'default_option'           => $default_option,
                    'subscribe'                => $subscribe,
                ),
                'subscribe-and-save-for-woocommerce-subscription',
                SASWS_TEMPLATE_PATH
            );
        }
    }

endif;
?>