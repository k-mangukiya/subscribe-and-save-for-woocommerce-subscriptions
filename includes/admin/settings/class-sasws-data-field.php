<?php

if ( ! defined( 'ABSPATH' ) ) exit;

if( ! class_exists( 'SASWS_Data_Fields' ) ) :

    class SASWS_Data_Fields {

        public static function general_Options() {
            $fields = array(
                'product_subscribe' => array(
                    'name'       => esc_html__( 'Allow Product Subscribe', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type' => 'select',
                    'options'    => array(
                        'optional'  => esc_html__( 'Yes, subscribe is optional', 'subscribe-and-save-for-woocommerce-subscription' ),
                        'mandatory' => esc_html__( 'Yes, subscribe is mandatory', 'subscribe-and-save-for-woocommerce-subscription' ),
                        'no'        => esc_html__( 'No', 'subscribe-and-save-for-woocommerce-subscription' ),
                    ),
                    'default'    => 'no',
                    'data_hide'  => '.deafult_product, .sasws_subscribe_rule_link',
                    'data_show_map'  => array(
                        'optional'  => '.deafult_product, .sasws_subscribe_rule_link',
                        'mandatory' => '.deafult_product, .sasws_subscribe_rule_link'
                    ),
                    'link_class' => 'sasws_subscribe_rule_link', // Add link
                    'link_url'   => esc_url( admin_url( 'admin.php?page=spiderwares-sasws&tab=plans-and-rules-setting&rule_type=product' ) ),
                    'link_text'  => esc_html__( 'Create or Edit Product Subscribe Rule→', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'default_product_subscribe' => array(
                    'name'       => esc_html__( 'Default Product Subscribe Selection', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type' => 'select',
                    'options'    => array(
                        'purchase'   => esc_html__( 'One-time purchase', 'subscribe-and-save-for-woocommerce-subscription' ),
                        'subscribe' => esc_html__( 'Subscribe & Save', 'subscribe-and-save-for-woocommerce-subscription' ),
                    ),
                    'default'    => 'purchase',
                    'class'      => 'deafult_product',
                ),
                'cart_subscribe' => array(
                    'name'       => esc_html__( 'Allow Cart Subscribe', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type' => 'select',
                    'options'    => array(
                        'optional'  => esc_html__( 'Yes, subscribe is optional', 'subscribe-and-save-for-woocommerce-subscription' ),
                        'mandatory' => esc_html__( 'Yes, subscribe is mandatory', 'subscribe-and-save-for-woocommerce-subscription' ),
                        'no'        => esc_html__( 'No', 'subscribe-and-save-for-woocommerce-subscription' ),
                    ),
                    'default'    => 'no',
                    'data_hide'  => '.deafult_cart, .sasws_cart_rule_link',
                    'data_show_map'  => array(
                        'optional'  => '.deafult_cart, .sasws_cart_rule_link',
                        'mandatory' => '.deafult_cart, .sasws_cart_rule_link'
                    ),
                    'link_class' => 'sasws_cart_rule_link', // Add link
                    'link_url'   => esc_url( admin_url( 'admin.php?page=spiderwares-sasws&tab=plans-and-rules-setting&rule_type=cart' ) ),
                    'link_text'  => esc_html__( 'Create or Edit Cart Subscribe Rule→', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'default_cart_subscribe' => array(
                    'name'       => esc_html__( 'Default Cart Subscribe Selection', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type' => 'select',
                    'options'    => array(
                        'purchase'   => esc_html__( 'One-time purchase', 'subscribe-and-save-for-woocommerce-subscription' ),
                        'subscribe' => esc_html__( 'Subscribe & Save', 'subscribe-and-save-for-woocommerce-subscription' ),
                    ),
                    'default'    => 'purchase',
                    'class'      => 'deafult_cart',
                ),
            );

            return $fields;
        }

        public static function label_Options() {
            $fields = array(
                'purchase_label'  => array(
                    'name'        => esc_html__( 'One-time Purchase Option Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type'  => 'text',
                    'default'     => esc_html__( 'One-time purchase', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Label for the one-time purchase option.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'subscribe_label' => array(
                    'name'        => esc_html__( 'Subscribe & Save Option Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type'  => 'text',
                    'default'     => esc_html__( 'Subscribe & Save', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Label for the subscription option.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'billing_plan_label' => array(
                    'name'       => esc_html__( 'Billing Plans Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type' => 'text',
                    'default'     => esc_html__( 'Billing plans', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Label for the plan selection area.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'billing_discount_label' => array(
                    'name'        => esc_html__( 'Billing Discount Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type'  => 'text',
                    /* translators: %s: The percentage discount amount for the subscription (e.g., '10'). */
                    'default'     => esc_html__( 'Save {subscribe_discount}%', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Text showing the discount amount.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'billing_interval_label' => array(
                    'name'        => esc_html__( 'Billing Interval Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type'  => 'text',
                    'default'     => esc_html__( 'Billing interval', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Label used for how often the customer is billed.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'billing_period_label' => array(
                    'name'        => esc_html__( 'Billing Period Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type'  => 'text',
                    'default'     => esc_html__( 'Billing period', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Label that describes the length of each billing cycle.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
                'billing_expire_label' => array(
                    'name'        => esc_html__( 'Billing Expiration Label', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type'  => 'text',
                    'default'     => esc_html__( 'Billing expiration', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'description' => esc_html__( 'Label for when the subscription ends.', 'subscribe-and-save-for-woocommerce-subscription' ),
                ),
            );

            return $fields;
        } 

        public static function plan_options() {
            $fields =  array(
                'plan_type' => array(
                    'label'   => esc_html__('Plan Type', 'subscribe-and-save-for-woocommerce-subscription'),
                    'field_type'   => 'select',
                    'options' => array(
                        'predefined'        => esc_html__('Predefined', 'subscribe-and-save-for-woocommerce-subscription'),
                        'customer-defined'  => esc_html__('Customer Defined', 'subscribe-and-save-for-woocommerce-subscription'),
                    ),
                    'data_hide'     => '.sasws-customer-defined, .sasws-subscription-interval-length',
                    'data_show_map' => array(
                        'predefined' => '.sasws-customer-defined',
                        'customer-defined' => '.sasws-subscription-interval-length',
                    ),
                ),
                'discount' => array(
                    'label'       => esc_html__('Subscription Discount %', 'subscribe-and-save-for-woocommerce-subscription'),
                    'field_type'   => 'number',
                    'placeholder' => 'e.g. 5',
                    'min'         => '0',
                    'max'         => '100',
                ),
                'subscription_interval' => array(
                    'label'      => esc_html__('Subscription interval', 'subscribe-and-save-for-woocommerce-subscription'),
                    'field_type' => 'group',
                    'class'      => 'sasws-customer-defined',
                    'fields'     => array(
                        'interval_freq' => array(
                            'field_type' => 'select',
                            'options'    => array(
                                'every'     => esc_html__('every', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 2nd' => esc_html__('every 2nd', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                        'interval_period_unit' => array(
                            'field_type' => 'select',
                            'options'    => array(
                                'day'   => esc_html__('day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'week'  => esc_html__('week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'month' => esc_html__('month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'year'  => esc_html__('year', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                    ),
                ),
                'expire_option' => array(
                    'label' => esc_html__( 'Expire After', 'subscribe-and-save-for-woocommerce-subscription' ),
                    'field_type' => 'select',
                    'class'   => 'sasws-customer-defined sasws-expire-option',
                    'options' => array_merge(
                        [ 'cancel' => esc_html__( 'Do not stop until cancelled', 'subscribe-and-save-for-woocommerce-subscription' ) ],
                        array_combine(
                            range( 1, 24 ),
                            array_map( 
                                fn( $i ) => sprintf( 
                                /* translators: %d: Number of days after which the subscription expires (e.g., '1', '2'). */
                                esc_html__( '%d day', 'subscribe-and-save-for-woocommerce-subscription' ), 
                                $i 
                            ), 
                            range( 1, 24 ) )
                        )
                    ),
                ),
                'signup_fee' => array(
                    'label'       => esc_html__('Signup Fee', 'subscribe-and-save-for-woocommerce-subscription'),
                    'field_type'  => 'number',
                    'placeholder' => 'e.g. 10',
                    'min'         => '0',
                    'step'        => '0.10',
                ),
                'free_trial' => array(
                    'label'      => esc_html__('Free Trial', 'subscribe-and-save-for-woocommerce-subscription'),
                    'field_type' => 'group',
                    'fields'     => array(
                        'trial_duration' => array(
                            'field_type'  => 'number',
                            'placeholder' => '0',
                            'min'         => '0',
                        ),
                        'trial_period' => array(
                            'field_type' => 'select',
                            'options' => array(
                                'day'   => esc_html__('day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'week'  => esc_html__('week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'month' => esc_html__('month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'year'  => esc_html__('year', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                    ),
                ),
                'subscription_interval_length' => array(
                    'label'      => esc_html__('Subscription interval and length', 'subscribe-and-save-for-woocommerce-subscription'),
                    'field_type' => 'group',
                    'class'      => 'sasws-subscription-interval-length',
                    'headers' => array(
                        'period'  => esc_html__('Period', 'subscribe-and-save-for-woocommerce-subscription'),
                        'interval'=> esc_html__('Interval', 'subscribe-and-save-for-woocommerce-subscription'),
                        'expire'  => esc_html__('Expire After', 'subscribe-and-save-for-woocommerce-subscription'),
                    ),
                    'fields'     => array(
                        'day' => array(
                            'field_type' => 'checkbox',
                            'options'    => array(
                                'day'    => esc_html__('Day', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => '1',
                        ),
                        'day_min' => array(
                            'label'    => esc_html__('Min', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every'     => esc_html__('every day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 2nd' => esc_html__('every 2nd day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th day', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                        'day_max' => array(
                            'label'    => esc_html__('Max', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every 2nd' => esc_html__('every 2nd day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th day', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th day', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => 'every 6th',
                        ),
                        'day_expire_min' => array(
                            'label' => esc_html__( 'Min', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_combine(
                                range( 1, 90 ),
                                array_map(
                                    fn( $i ) => sprintf(
                                        /* translators: %d: Number of days for the minimum expiration period (e.g., '1', '2'). */
                                        esc_html__( '%d day', 'subscribe-and-save-for-woocommerce-subscription' ),
                                        $i
                                    ),
                                    range( 1, 90 )
                                )
                            ),
                        ),
                        'day_expire_max' => array(
                            'label' => esc_html__( 'Max', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_merge(
                                [ 'cancel' => esc_html__( 'Do not stop until cancelled', 'subscribe-and-save-for-woocommerce-subscription' ) ],
                                array_combine(
                                    range( 1, 90 ),
                                    array_map(
                                        fn( $i ) => sprintf(
                                            /* translators: %d: Number of days for the maximum expiration period (e.g., '1', '2'). */
                                            esc_html__( '%d day', 'subscribe-and-save-for-woocommerce-subscription' ),
                                            $i
                                        ),
                                        range( 1, 90 )
                                    )
                                )
                            ),
                        ),
                        'week' => array(
                            'field_type' => 'checkbox',
                            'options'    => array(
                                'week'     => esc_html__('Week', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => '1',
                        ),
                        'week_min' => array(
                            'label'    => esc_html__('Min', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every'     => esc_html__('every week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 2nd' => esc_html__('every 2nd week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th week', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                        'week_max' => array(
                            'label'    => esc_html__('Max', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every 2nd' => esc_html__('every 2nd week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th week', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th week', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => 'every 6th',
                        ),
                        'week_expire_min' => array(
                            'label' => esc_html__( 'Min', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_combine(
                                range( 1, 52 ),
                                array_map(
                                    fn( $i ) => sprintf(
                                        /* translators: %d: Number of weeks for the minimum expiration period (e.g., '1', '2'). */
                                        esc_html__( '%d week', 'subscribe-and-save-for-woocommerce-subscription' ),
                                        $i
                                    ),
                                    range( 1, 52 )
                                )
                            ),
                        ),
                        'week_expire_max' => array(
                            'label' => esc_html__( 'Max', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_merge(
                                [ 'cancel' => esc_html__( 'Do not stop until cancelled', 'subscribe-and-save-for-woocommerce-subscription' ) ],
                                array_combine(
                                    range( 1, 52 ),
                                    array_map(
                                        fn( $i ) => sprintf(
                                            /* translators: %d: Number of weeks for the maximum expiration period (e.g., '1', '2'). */
                                            esc_html__( '%d week', 'subscribe-and-save-for-woocommerce-subscription' ),
                                            $i
                                        ),
                                        range( 1, 52 )
                                    )
                                )
                            ),
                        ),
                        'month' => array(
                            'field_type' => 'checkbox',
                            'options'    => array(
                                'month'     => esc_html__('Month', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => '1',
                        ),
                        'month_min' => array(
                            'label'    => esc_html__('Min', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every'     => esc_html__('every month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 2nd' => esc_html__('every 2nd month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th month', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                        'month_max' => array(
                            'label'    => esc_html__('Max', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every 2nd' => esc_html__('every 2nd month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th month', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th month', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => 'every 6th',
                        ),
                       'month_expire_min' => array(
                            'label' => esc_html__( 'Min', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_combine(
                                range( 1, 24 ),
                                array_map(
                                    fn( $i ) => sprintf(
                                        /* translators: %d: Number of months for the minimum expiration period (e.g., '1', '2'). */
                                        esc_html__( '%d month', 'subscribe-and-save-for-woocommerce-subscription' ),
                                        $i
                                    ),
                                    range( 1, 24 )
                                )
                            ),
                        ),
                        'month_expire_max' => array(
                            'label' => esc_html__( 'Max', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_merge(
                                [ 'cancel' => esc_html__( 'Do not stop until cancelled', 'subscribe-and-save-for-woocommerce-subscription' ) ],
                                array_combine(
                                    range( 1, 24 ),
                                    array_map(
                                        fn( $i ) => sprintf(
                                            /* translators: %d: Number of months for the maximum expiration period (e.g., '1', '2'). */
                                            esc_html__( '%d month', 'subscribe-and-save-for-woocommerce-subscription' ),
                                            $i
                                        ),
                                        range( 1, 24 )
                                    )
                                )
                            ),
                        ),
                        'year' => array(
                            'field_type' => 'checkbox',
                            'options'    => array(
                                'year'     => esc_html__('Year', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => '1',
                        ),
                        'year_min' => array(
                            'label'    => esc_html__('Min', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every'     => esc_html__('every year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 2nd' => esc_html__('every 2nd year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th year', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                        ),
                        'year_max' => array(
                            'label'    => esc_html__('Max', 'subscribe-and-save-for-woocommerce-subscription'),
                            'field_type' => 'select',
                            'options' => array(
                                'every 2nd' => esc_html__('every 2nd year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 3rd' => esc_html__('every 3rd year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 4th' => esc_html__('every 4th year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 5th' => esc_html__('every 5th year', 'subscribe-and-save-for-woocommerce-subscription'),
                                'every 6th' => esc_html__('every 6th year', 'subscribe-and-save-for-woocommerce-subscription'),
                            ),
                            'default'    => 'every 6th',
                        ),
                        'year_expire_min' => array(
                            'label' => esc_html__( 'Min', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_combine(
                                range( 1, 5 ),
                                array_map(
                                    fn( $i ) => sprintf(
                                        /* translators: %d: Number of years for the minimum expiration period (e.g., '1', '2'). */
                                        esc_html__( '%d year', 'subscribe-and-save-for-woocommerce-subscription' ),
                                        $i
                                    ),
                                    range( 1, 5 )
                                )
                            ),
                        ),
                        'year_expire_max' => array(
                            'label' => esc_html__( 'Max', 'subscribe-and-save-for-woocommerce-subscription' ),
                            'field_type' => 'select',
                            'options' => array_merge(
                                [ 'cancel' => esc_html__( 'Do not stop until cancelled', 'subscribe-and-save-for-woocommerce-subscription' ) ],
                                array_combine(
                                    range( 1, 5 ),
                                    array_map(
                                        fn( $i ) => sprintf(
                                            /* translators: %d: Number of years for the maximum expiration period (e.g., '1', '2'). */
                                            esc_html__( '%d year', 'subscribe-and-save-for-woocommerce-subscription' ),
                                            $i
                                        ),
                                        range( 1, 5 )
                                    )
                                )
                            ),
                        ),
                    ),
                ),

            );

            return $fields;
        }
        
    }

endif;