<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_Cart_Display' ) ) :

    /**
     * Class SASWS_Cart_Display
     *
     * Manages the display and application of subscription-related features in the
     * WooCommerce cart and checkout, including custom pricing, discounts, and subscription plans.
     */
    class SASWS_Cart_Display {

        /**
         * Initializes hooks for managing cart display, discounts, and subscription data.
         */
        public function __construct() {
            add_action( 'woocommerce_after_cart', [ $this, 'display_cart_description' ], 30 );
            add_action( 'woocommerce_after_cart', [ $this, 'display_cart_subscription' ], 30 );

            add_action( 'woocommerce_checkout_before_order_review', [ $this, 'display_cart_description' ], 30 );
            add_action( 'woocommerce_checkout_before_order_review', [ $this, 'display_cart_subscription' ], 30 );

            add_action( 'woocommerce_before_calculate_totals', [$this, 'set_price_in_cart'], 10 );
            add_filter( 'woocommerce_widget_cart_item_quantity', [ $this, 'mini_cart_price'], 10, 3 );

            add_action( 'woocommerce_cart_calculate_fees', [ $this, 'apply_cart_discount' ], 20 );
            add_action('wp_ajax_sasws_update_cart_fees', [ $this, 'set_cart_fees' ] );
            add_action('wp_ajax_nopriv_sasws_update_cart_fees', [ $this, 'set_cart_fees' ] );

            add_action( 'woocommerce_cart_totals_order_total_html', [ $this, 'add_date_in_cart_total' ] );
            add_action( 'woocommerce_review_order_after_order_total', [ $this, 'add_date_in_cart_total' ] );

            add_filter( 'woocommerce_cart_item_subtotal', [ $this, 'cart_item_price' ], 10, 3 );
            add_action( 'woocommerce_before_add_to_cart_button', [ $this, 'add_nonce_field' ] );
            add_filter( 'woocommerce_add_cart_item', [ $this, 'add_subscription_data' ], 10, 3 );

            // Add first renewal to order item meta
            add_action( 'woocommerce_checkout_create_order_line_item', [ $this, 'save_first_renewal_to_order_item' ], 10, 4 );
        }

        public function add_subscription_data( $cart_item_data, $cart_item_key ) {
            if ( ! isset( $_POST['sasws_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sasws_nonce'] ) ), 'sasws_nonce' ) ) :
                return $cart_item_data; 
            endif;

            if ( isset( $_POST['sasws_selected_plan_id'] ) && ! empty( $_POST['sasws_selected_plan_id'] ) ) :
                // Sanitize and unslash all POST variables
                $plan_id           = sanitize_text_field( wp_unslash( $_POST['sasws_selected_plan_id'] ) );
                $signup_fee        = floatval( wp_unslash( isset( $_POST['sasws_signup_fee'] ) ? $_POST['sasws_signup_fee'] : 0 ) );
                $discount          = floatval( wp_unslash( isset( $_POST['sasws_discount'] ) ? $_POST['sasws_discount'] : 0 ) );
                $trial_duration    = floatval( wp_unslash( isset( $_POST['sasws_trial_duration'] ) ? $_POST['sasws_trial_duration'] : 0 ) );
                $trial_period      = sanitize_text_field( wp_unslash( isset( $_POST['sasws_trial_period'] ) ? $_POST['sasws_trial_period'] : '' ) );
                $selected_period   = sanitize_text_field( wp_unslash( isset( $_POST['sasws_selected_period'] ) ? $_POST['sasws_selected_period'] : '' ) );
                $selected_interval = sanitize_text_field( wp_unslash( isset( $_POST['sasws_selected_interval'] ) ? $_POST['sasws_selected_interval'] : '' ) );
                $selected_expiration = sanitize_text_field( wp_unslash( isset( $_POST['sasws_selected_expiration'] ) ? $_POST['sasws_selected_expiration'] : '' ) );


                $cart_item_data['sasws_subscription_data'] = array(
                    'plan_id' => $plan_id,
                    'signup_fee' => $signup_fee,
                    'discount' => $discount,
                    'trial_duration' => $trial_duration,
                    'trial_period' => $trial_period,
                    'selected_period' => $selected_period,
                    'selected_interval' => $selected_interval,
                    'selected_expiration' => $selected_expiration,
                    'first_renewal' => $this->calculate_first_renewal(
                        $plan_id,
                        $selected_period,
                        $selected_interval,
                        $trial_duration,
                        $trial_period
                    ),
                );

                if ( isset( $_POST['sasws_selected_price'] ) ) :
                    $cart_item_data['sasws_custom_price'] = floatval( wp_unslash( $_POST['sasws_selected_price'] ) );
                endif;
            endif;
            return $cart_item_data;
        }

        /**
         * Output nonce field in product add-to-cart form
         */
        public function add_nonce_field() {
            wp_nonce_field( 'sasws_add_to_cart_action', 'sasws_nonce' );
        }

        private function calculate_first_renewal( $plan_id, $selected_period, $selected_interval, $trial_duration, $trial_period ) {
            $first_renewal = '';
            if ( ! empty( $plan_id ) ) :
                $current_date = current_time( 'timestamp' );
                $interval_num = 1;
                $period = $selected_period;
                $plan_type = get_post_meta( $plan_id, 'plan_type', true );

                if ( $plan_type !== 'customer-defined' || empty( $selected_period ) || empty( $selected_interval ) ) :
                    $interval_freq      = get_post_meta( $plan_id, 'interval_freq', true );
                    $interval_unit      = get_post_meta( $plan_id, 'interval_period_unit', true );
                    $selected_interval  = $interval_freq === 'every' ? 'every' : $interval_freq;
                    $period             = $interval_unit;
                    $interval_num       = $interval_freq === 'every' ? 1 : intval( $interval_freq );
                else :
                    if ( $selected_interval !== 'every' ) :
                        preg_match( '/(\d+)/', $selected_interval, $matches );
                        $interval_num = ! empty( $matches[1] ) ? intval( $matches[1] ) : 1;
                    endif;
                endif;

                $start_date = $current_date;
                if ( $trial_duration > 0 && ! empty( $trial_period ) ) :
                    $start_date = strtotime( "+{$trial_duration} {$trial_period}", $current_date );
                endif;

                switch ( $period ) :
                    case 'day':
                        $first_renewal = date_i18n( 'F j, Y', strtotime( "+{$interval_num} day", $start_date ) );
                        break;
                    case 'week':
                        $first_renewal = date_i18n( 'F j, Y', strtotime( "+{$interval_num} week", $start_date ) );
                        break;
                    case 'month':
                        $first_renewal = date_i18n( 'F j, Y', strtotime( "+{$interval_num} month", $start_date ) );
                        break;
                    case 'year':
                        $first_renewal = date_i18n( 'F j, Y', strtotime( "+{$interval_num} year", $start_date ) );
                        break;
                endswitch;
            endif;
            return $first_renewal;
        }

        public function cart_item_price( $price, $cart_item, $cart_item_key ) {
            if ( isset( $cart_item['sasws_custom_price'] ) && isset( $cart_item['sasws_subscription_data'] ) ) :
                $price = wc_price( $cart_item['sasws_custom_price'] );
                $sub_data = $cart_item['sasws_subscription_data'];
                if ( ! empty( $sub_data['discount'] ) && $sub_data['discount'] > 0 ) :
                    $price .= sprintf( ' <small>(Discount: %s%% off)</small>', $sub_data['discount'] );
                endif;
                if ( ! empty( $sub_data['signup_fee'] ) && $sub_data['signup_fee'] > 0 ) :
                    $price .= sprintf( ' <small>(%s signup fee)</small>', wc_price( $sub_data['signup_fee'] ) );
                endif;
                if ( ! empty( $sub_data['first_renewal'] ) ) :
                    $price .= sprintf( ' <small>(First Renewal: %s)</small>', esc_html( $sub_data['first_renewal'] ) );
                endif;
            endif;
            return $price;
        }

        public function set_cart_fees() {
            $nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
            if ( ! $nonce || ! wp_verify_nonce( $nonce, 'sasws_nonce' ) ) :
                wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
            endif;

            $plan_id             = isset( $_POST['plan_id'] ) ? sanitize_text_field( wp_unslash( $_POST['plan_id'] ) ) : '';
            $signup_fee          = isset( $_POST['signup_fee'] ) ? floatval( wp_unslash( $_POST['signup_fee'] ) ) : 0;
            $discount            = isset( $_POST['discount'] ) ? floatval( wp_unslash( $_POST['discount'] ) ) : 0;
            $trial_duration      = isset( $_POST['trial_duration'] ) ? floatval( wp_unslash( $_POST['trial_duration'] ) ) : 0;
            $trial_period        = isset( $_POST['trial_period'] ) ? sanitize_text_field( wp_unslash( $_POST['trial_period'] ) ) : '';
            $selected_period     = isset( $_POST['sasws_selected_period'] ) ? sanitize_text_field( wp_unslash( $_POST['sasws_selected_period'] ) ) : '';
            $selected_interval   = isset( $_POST['sasws_selected_interval'] ) ? sanitize_text_field( wp_unslash( $_POST['sasws_selected_interval'] ) ) : '';
            $selected_expiration = isset( $_POST['sasws_selected_expiration'] ) ? sanitize_text_field( wp_unslash( $_POST['sasws_selected_expiration'] ) ) : '';
            $product_id          = isset( $_POST['product_id'] ) ? intval( wp_unslash( $_POST['product_id'] ) ) : 0;

            $first_renewal = $this->calculate_first_renewal( $plan_id, $selected_period, $selected_interval, $trial_duration, $trial_period );
            // Store subscription data in session
            $session_key = 'sasws_subscription_data_' . $product_id;
            if ( empty( $plan_id ) ) :
                WC()->session->set( $session_key, null );
                WC()->session->set( 'sasws_plan_id', '' );
                WC()->session->set( 'sasws_signup_fee', 0 );
                WC()->session->set( 'sasws_discount', 0 );
                WC()->session->set( 'sasws_trial_duration', 0 );
                WC()->session->set( 'sasws_trial_period', '' );
                WC()->session->set( 'sasws_selected_period', '' );
                WC()->session->set( 'sasws_selected_interval', '' );
                WC()->session->set( 'sasws_selected_expiration', '' );
                WC()->session->set( 'sasws_first_renewal', '' );
            else :
                WC()->session->set( $session_key, array(
                    'plan_id' => $plan_id,
                    'signup_fee' => $signup_fee,
                    'discount' => $discount,
                    'trial_duration' => $trial_duration,
                    'trial_period' => $trial_period,
                    'selected_period' => $selected_period,
                    'selected_interval' => $selected_interval,
                    'selected_expiration' => $selected_expiration,
                    'first_renewal' => $first_renewal,
                ) );
                WC()->session->set( 'sasws_plan_id', $plan_id );
                WC()->session->set( 'sasws_signup_fee', $signup_fee );
                WC()->session->set( 'sasws_discount', $discount );
                WC()->session->set( 'sasws_trial_duration', $trial_duration );
                WC()->session->set( 'sasws_trial_period', $trial_period );
                WC()->session->set( 'sasws_selected_period', $selected_period );
                WC()->session->set( 'sasws_selected_interval', $selected_interval );
                WC()->session->set( 'sasws_selected_expiration', $selected_expiration );
                WC()->session->set( 'sasws_first_renewal', $first_renewal );
            endif;

            // Recalculate cart totals to apply fees
            WC()->cart->calculate_totals();

            wp_send_json_success( array(
                'plan_id' => $plan_id,
                'signup_fee' => $signup_fee,
                'discount' => $discount,
                'trial_duration' => $trial_duration,
                'trial_period' => $trial_period,
                'sasws_selected_period' => $selected_period,
                'sasws_selected_interval' => $selected_interval,
                'sasws_selected_expiration' => $selected_expiration,
                'first_renewal' => $first_renewal,
                'product_id' => $product_id,
            ) );
        }

        public function apply_cart_discount( $cart ) {
            if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;

            $plan_id        = WC()->session->get('sasws_plan_id');
            $signup_fee     = WC()->session->get('sasws_signup_fee');
            $discount       = WC()->session->get('sasws_discount');
            $trial_duration = WC()->session->get('sasws_trial_duration');
            $trial_period   = WC()->session->get('sasws_trial_period');
            $first_renewal  = WC()->session->get('sasws_first_renewal');

            $rules = SASWS_Rule_Display::get_active_rules();
            $current_user = wp_get_current_user();
            $cart_rule = null;
            $subtotal = WC()->cart ? WC()->cart->get_cart_contents_total() : 0;

            foreach ( $rules as $rule ) :
                $rule_type = get_post_meta( $rule->ID, 'sasws_rule_type', true );
                if ( $rule_type !== 'cart' ) continue;
                if ( ! SASWS_Rule_Display::user_rule( $rule, $current_user ) ) continue;

                $minimum_subtotal = get_post_meta( $rule->ID, 'minimum_subtotal', true );
                $maximum_subtotal = get_post_meta( $rule->ID, 'maximum_subtotal', true );

                if ( $minimum_subtotal !== '' && $subtotal < floatval( $minimum_subtotal ) ) continue;
                if ( $maximum_subtotal !== '' && $subtotal > floatval( $maximum_subtotal ) ) continue;

                $cart_rule = $rule;
                break;
            endforeach;

            if ( ! $cart_rule ) :
                WC()->session->set( 'sasws_plan_id', '' );
                WC()->session->set( 'sasws_signup_fee', 0 );
                WC()->session->set( 'sasws_discount', 0 );
                WC()->session->set( 'sasws_trial_duration', 0 );
                WC()->session->set( 'sasws_trial_period', '' );
                WC()->session->set( 'sasws_selected_period', '' );
                WC()->session->set( 'sasws_selected_interval', '' );
                WC()->session->set( 'sasws_selected_expiration', '' );
                WC()->session->set( 'sasws_first_renewal', '' );
                return;
            endif;

            if ( $discount > 0 && ! ( $trial_duration > 0 && $trial_period ) ) :
                $discount_amount = -1 * ( $subtotal * $discount / 100 );
                $cart->add_fee(
                    esc_html__( 'Subscription Discount', 'subscribe-and-save-for-woocommerce-subscription' ),
                    $discount_amount
                );
            endif;

            if ( $signup_fee > 0 ) :
                $cart->add_fee(
                    esc_html__( 'Signup Fee', 'subscribe-and-save-for-woocommerce-subscription' ),
                    $signup_fee
                );
            endif;

            foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) :
                if ( ! empty( $first_renewal ) ) :
                    $cart->cart_contents[$cart_item_key]['sasws_first_renewal'] = $first_renewal;
                endif;
            endforeach;
        }

        public function set_price_in_cart( $cart ) {
            if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;

            $first_renewal = WC()->session->get('sasws_first_renewal', '');

            foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) :
                if ( isset( $cart_item['sasws_custom_price'] ) ) :
                    $cart->cart_contents[$cart_item_key]['data']->set_price( $cart_item['sasws_custom_price'] );
                endif;
                if ( ! empty( $first_renewal ) ) :
                    $cart->cart_contents[$cart_item_key]['sasws_first_renewal'] = $first_renewal;
                endif;
            endforeach;
        }

        public function mini_cart_price( $html, $cart_item, $cart_item_key ) {
            if ( isset( $cart_item['sasws_custom_price'] ) ) :
                $qty = $cart_item['quantity'];
                $price = wc_price( $cart_item['sasws_custom_price'] );
                $discount_text = '';
                if ( isset( $cart_item['sasws_subscription_data']['discount'] ) && $cart_item['sasws_subscription_data']['discount'] > 0 ) :
                    $discount_text = sprintf( ' <small>(Discount: %s%% off)</small>', $cart_item['sasws_subscription_data']['discount'] );
                endif;
                if ( ! empty( $cart_item['sasws_subscription_data']['signup_fee'] ) && $cart_item['sasws_subscription_data']['signup_fee'] > 0 ) :
                    $price .= sprintf( ' <small>(%s signup fee)</small>', wc_price( $cart_item['sasws_subscription_data']['signup_fee'] ) );
                endif;
                if ( ! empty( $cart_item['sasws_subscription_data']['first_renewal'] ) ) :
                    $price .= sprintf( ' <small>(First Renewal: %s)</small>', esc_html( $cart_item['sasws_subscription_data']['first_renewal'] ) );
                endif;
                $html = sprintf( '%d &times; %s%s', $qty, $price, $discount_text );
            endif;
            return $html;
        }

        public function save_first_renewal_to_order_item( $item, $cart_item_key, $values, $order ) {
            if ( isset( $values['sasws_subscription_data']['first_renewal'] ) && ! empty( $values['sasws_subscription_data']['first_renewal'] ) ) :
                $item->add_meta_data( esc_html__( 'First Renewal', 'subscribe-and-save-for-woocommerce-subscription' ), $values['sasws_subscription_data']['first_renewal'] );
            endif;
        }

        public function display_cart_description() {
            if ( ! is_cart() && ! is_checkout() ) return;

            $rules = SASWS_Rule_Display::get_active_rules();
            $current_user = wp_get_current_user();

            foreach ( $rules as $rule ) :
                $rule_id = $rule->ID;
                $description = get_post_meta( $rule_id, 'rule_description', true );
                $rule_type = get_post_meta( $rule_id, 'sasws_rule_type', true );

                if ( empty( $description ) || $rule_type !== 'cart' ) continue;
                if ( ! SASWS_Rule_Display::user_rule( $rule, $current_user ) ) continue;

                $minimum_subtotal = get_post_meta( $rule->ID, 'minimum_subtotal', true );
                $maximum_subtotal = get_post_meta( $rule->ID, 'maximum_subtotal', true );
                $subtotal = WC()->cart ? WC()->cart->get_cart_contents_total() : 0;

                if ( $minimum_subtotal !== '' && $subtotal < floatval( $minimum_subtotal ) ) continue;
                if ( $maximum_subtotal !== '' && $subtotal > floatval( $maximum_subtotal ) ) continue;

                echo wp_kses_post( $description );
            endforeach;
        }

        public function display_cart_subscription() {
            if ( ! is_cart() && ! is_checkout() ) return;

            $settings       = get_option( 'sasws_settings', [] );
            $current_user   = wp_get_current_user();
            $rules          = SASWS_Rule_Display::get_active_rules();
            $plan_options   = SASWS_Data_Fields::plan_options();

            $option_type            = 'cart';
            $billing_options_id     = 'sasws_billing_options_cart';
            $billing_plan_name      = 'sasws_plan_cart';
            $default_option         = isset( $settings['default_cart_subscribe'] ) ? $settings['default_cart_subscribe'] : '';
            $subscribe              = isset( $settings['cart_subscribe'] ) ? $settings['cart_subscribe'] : '';
            $purchase_label         = isset( $settings['purchase_label'] ) ? $settings['purchase_label'] : '';
            $subscribe_label        = isset( $settings['subscribe_label'] ) ? $settings['subscribe_label'] : '';
            $billing_plan_label     = isset( $settings['billing_plan_label'] ) ? $settings['billing_plan_label'] : '';
            $billing_discount_label = isset( $settings['billing_discount_label'] ) ? $settings['billing_discount_label'] : '';
            $billing_interval_label = isset( $settings['billing_interval_label'] ) ? $settings['billing_interval_label'] : '';
            $billing_period_label   = isset( $settings['billing_period_label'] ) ? $settings['billing_period_label'] : '';
            $billing_expire_label   = isset( $settings['billing_expire_label'] ) ? $settings['billing_expire_label'] : '';

            if ( $subscribe === 'no' ) return;

            $interval_fields = isset( $plan_options['subscription_interval_length']['fields'] ) ? $plan_options['subscription_interval_length']['fields'] : [];
            $expire = [];
            $interval = [];
            $all_periods = [];

            foreach ( $interval_fields as $key => $field ) :
                if ( isset( $field['options'][ $key ] ) ) :
                    $all_periods[ $key ] = $field['options'][ $key ];
                endif;
                if ( strpos( $key, '_expire_min' ) !== false ) :
                    $expire[ $key ] = isset( $field['options'] ) ? $field['options'] : [];
                endif;
                if ( strpos( $key, '_min' ) && strpos( $key, '_max' ) === false ) :
                    $interval[ $key ] = isset( $field['options'] ) ? $field['options'] : [];
                endif;
            endforeach;

            $cart_rule = [];
            $plans = [];
            $periods = [];
            $currency = get_woocommerce_currency_symbol();
            $product_price = 0;
            $product_id = 0;

            $selected_plan_id = WC()->session->get('sasws_plan_id', '');

            foreach ( $rules as $rule ) :
                $rule_type = get_post_meta( $rule->ID, 'sasws_rule_type', true );
                if ( $rule_type !== 'cart' ) continue;
                if ( ! SASWS_Rule_Display::user_rule( $rule, $current_user ) ) continue;

                $minimum_subtotal = get_post_meta( $rule->ID, 'minimum_subtotal', true );
                $maximum_subtotal = get_post_meta( $rule->ID, 'maximum_subtotal', true );
                $subtotal = WC()->cart ? WC()->cart->get_cart_contents_total() : 0;

                if ( $minimum_subtotal !== '' && $subtotal < floatval( $minimum_subtotal ) ) continue;
                if ( $maximum_subtotal !== '' && $subtotal > floatval( $maximum_subtotal ) ) continue;

                $cart_rule = $rule;
                break;
            endforeach;

            if ( $cart_rule ) :
                $selected_plan_ids = get_post_meta( $cart_rule->ID, 'sasws_selected_plan', true );
                $selected_plan_ids = is_array( $selected_plan_ids ) ? $selected_plan_ids : [];

                if ( ! empty( $selected_plan_ids ) ) :
                    $raw_plans = get_posts(array(
                        'post_type' => 'subscribe_plan',
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                        'post__in' => array_map( 'intval', $selected_plan_ids ),
                        'meta_query' => array(
                            array(
                                'key' => 'sasws_plan_status',
                                'value' => 'active',
                                'compare' => '=',
                            ),
                        ),
                    ));

                    $subtotal = WC()->cart ? WC()->cart->get_cart_contents_total() : 0;

                    foreach ( $raw_plans as $plan ) :
                        $discount = floatval( get_post_meta( $plan->ID, 'discount', true ) );
                        $label_text = $discount > 0 ? str_replace('{subscribe_discount}', $discount, $billing_discount_label) : '';
                        $discounted_price = $discount > 0 ? $subtotal - ( $subtotal * $discount / 100 ) : $subtotal;
                        $price_text = wc_price( $discounted_price );

                        $plan->discount       = $discount;
                        $plan->label_text     = $label_text;
                        $plan->price_text     = $price_text;
                        $plan->plan_type      = get_post_meta( $plan->ID, 'plan_type', true );
                        $plan->interval_freq  = get_post_meta( $plan->ID, 'interval_freq', true );
                        $plan->interval_unit  = get_post_meta( $plan->ID, 'interval_period_unit', true );
                        $plan->expire_option  = get_post_meta( $plan->ID, 'expire_option', true );
                        $plan->signup_fee     = floatval( get_post_meta( $plan->ID, 'signup_fee', true ) );
                        $plan->trial_duration = floatval( get_post_meta( $plan->ID, 'trial_duration', true ) );
                        $plan->trial_period   = get_post_meta( $plan->ID, 'trial_period', true );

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

                $cart = WC()->cart;
                if ( $cart && ! empty( $cart->get_cart() ) ) :
                    foreach ( $cart->get_cart() as $cart_item ) :
                        $product_id = isset( $cart_item['product_id'] ) ? $cart_item['product_id'] : 0;
                        $product = wc_get_product( $product_id );
                        if ( $product ) :
                            $product_price = $cart->get_cart_contents_total();
                            break;
                        endif;
                    endforeach;
                endif;

                wc_get_template(
                    'managefield/frontend.php',
                    array(
                        'product_id'                => $product_id,
                        'purchase_label'            => $purchase_label,
                        'subscribe_label'           => $subscribe_label,
                        'billing_plan_label'        => $billing_plan_label,
                        'billing_discount_label'    => $billing_discount_label,
                        'billing_interval_label'    => $billing_interval_label,
                        'billing_period_label'      => $billing_period_label,
                        'billing_expire_label'      => $billing_expire_label,
                        'plans'                     => $plans,
                        'product_price'             => $product_price,
                        'currency'                  => $currency,
                        'periods'                   => $periods,
                        'interval'                  => $interval,
                        'expire'                    => $expire,
                        'option_type'               => $option_type,
                        'billing_options_id'        => $billing_options_id,
                        'billing_plan_name'         => $billing_plan_name,
                        'default_option'            => $default_option,
                        'subscribe'                 => $subscribe,
                        'selected_plan_id'          => $selected_plan_id,
                    ),
                    'subscribe-and-save-for-woocommerce-subscription',
                    SASWS_TEMPLATE_PATH
                );
            endif;
        }

        public function add_date_in_cart_total( $value ) {
            if ( ! is_cart() && ! is_checkout() ) return $value;

            $plan_id = WC()->session->get( 'sasws_plan_id', '' );
            if ( ! empty( $plan_id ) ) :
                $first_renewal = WC()->session->get( 'sasws_first_renewal', '' );

                $value .= '<div class="cart-date-row">';
                if ( ! empty( $first_renewal ) ) :
                    $value .= '<br><small><strong>First Renewal:</strong> ' . esc_html( $first_renewal ) . '</small>';
                endif;
                $value .= '</div>';
            endif;

            return $value;
        }
    }

endif;