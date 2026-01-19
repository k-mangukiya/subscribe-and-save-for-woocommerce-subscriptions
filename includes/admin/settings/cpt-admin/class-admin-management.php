<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_CPT_Admin_Management' ) ) :

    /**
     * Class SASWS_CPT_Admin_Management
     *
     * Handles admin menu, meta boxes, and saving post meta
     */
    class SASWS_CPT_Admin_Management {

        /**
         * registers hooks for admin functionality.
         */
        public function __construct() {
            add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
            add_action( 'add_meta_boxes_subscribe_plan', [ $this, 'add_plan_meta_box' ] );
            add_action( 'add_meta_boxes_subscribe_rule', [ $this, 'add_rule_meta_box' ] );
            add_action( 'save_post_subscribe_plan', [ $this, 'save_plan_meta' ], 10, 1 );
            add_action( 'save_post_subscribe_rule', [ $this, 'save_rule_meta' ], 10, 1 );
        }

        /**
         * Adds top-level admin menu for Plans & Rules.
         */
        public function add_admin_menu() {
            add_menu_page(
                esc_html__( 'Plans & Rules', 'subscribe-and-save-for-woocommerce-subscription' ),
                esc_html__( 'Plans & Rules', 'subscribe-and-save-for-woocommerce-subscription' ),
                'manage_options',
                'sasws-plans-rules',
                null,
                'dashicons-list-view',
                15
            );
        }

        /**
         * Registers meta boxes for Subscribe Plan post type.
         */
        public function add_plan_meta_box() {
            add_meta_box(
                'sasws_plan_details',
                esc_html__( 'Plan Details', 'subscribe-and-save-for-woocommerce-subscription' ),
                [ $this, 'render_plan_meta_box' ],
                'subscribe_plan',
                'normal',
                'high'
            );
            add_meta_box(
                'sasws_plan_actions',
                esc_html__( 'Actions', 'subscribe-and-save-for-woocommerce-subscription' ),
                [ $this, 'render_plan_actions_meta_box' ],
                'subscribe_plan',
                'side',
                'high'
            );
        }

        /**
         * Registers meta boxes for Subscribe Rule post type.
         */
        public function add_rule_meta_box() {
            add_meta_box(
                'sasws_rule_description',
                esc_html__( 'Rule Description — Displayed under shop and product pages', 'subscribe-and-save-for-woocommerce-subscription' ),
                [ $this, 'render_rule_description_meta_box' ],
                'subscribe_rule',
                'normal',
                'high'
            );
            add_meta_box(
                'sasws_rule_actions',
                esc_html__( 'Actions', 'subscribe-and-save-for-woocommerce-subscription' ),
                [ $this, 'render_rule_actions_meta_box' ],
                'subscribe_rule',
                'side',
                'high'
            );
            add_meta_box(
                'sasws_rule_data',
                esc_html__( 'Rule Data', 'subscribe-and-save-for-woocommerce-subscription' ),
                [ $this, 'render_rule_data_meta_box' ],
                'subscribe_rule',
                'normal',
                'high'
            );

            add_meta_box(
                'sasws_rule_type',
                esc_html__( 'Rule Type', 'subscribe-and-save-for-woocommerce-subscription' ),
                [ $this, 'render_rule_type_meta_box' ],
                'subscribe_rule',
                'side',
                'high'
            );
        }

         /**
         * Renders Rule Data meta box.
         *
         * @param WP_Post $post Current post object.
         */
        public function render_rule_data_meta_box( $post ) {
            $meta_keys = [
                'rule_description',
                'sasws_selected_plan',
                'product_filter',
                'products',
                'categories',
                'user_filter',
                'users',
                'user_roles',
                'minimum_subtotal',
                'maximum_subtotal',
            ];

            $fields = [];
            foreach ( $meta_keys as $key ) :
                $value = get_post_meta( $post->ID, $key, true );
                $fields[$key] = $value ?: ( in_array( $key, ['products', 'categories', 'users', 'user_roles', 'sasws_selected_plan'] ) ? [] : '' );
            endforeach;

            $plans = get_posts(array(
                'post_type'      => 'subscribe_plan',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
            ) );

            $rule_data_view = new SASWS_Rule_Data();
            $rule_data_view->rule_data( array(
                'fields' => $fields,
                'plans'  => $plans,
            ) );
        }

        /**
         * Renders Plan Actions meta box.
         *
         * @param WP_Post $post Current post object.
         */
        public function render_plan_actions_meta_box( $post ) {
            $status = get_post_meta( $post->ID, 'sasws_plan_status', true );

            wc_get_template(
                'managefield/actions.php',
                array( 
                    'post'      => $post,
                    'status'    => $status,
                    'field_key' => 'sasws_plan_status',
                    'post_type' => 'subscribe_plan'
                ),
                'subscribe-and-save-for-woocommerce-subscription',
                SASWS_TEMPLATE_PATH
            );
        }

        /**
         * Renders Rule Actions meta box.
         *
         * @param WP_Post $post Current post object.
         */
        public function render_rule_actions_meta_box( $post ) {
            $status = get_post_meta( $post->ID, 'sasws_rule_status', true );

            wc_get_template(
                'managefield/actions.php',
                array( 
                    'post'      => $post,
                    'status'    => $status,
                    'field_key' => 'sasws_rule_status',
                    'post_type' => 'subscribe_rule'
                ),
                'subscribe-and-save-for-woocommerce-subscription',
                SASWS_TEMPLATE_PATH
            );
        }

        /**
         * Renders Plan Details meta box.
         *
         * @param WP_Post $post Current post object.
         */
        public function render_plan_meta_box( $post ) {
            wp_nonce_field( 'sasws_plan_meta_box', 'sasws_plan_meta_nonce' );
            $fields  = SASWS_Data_Fields::plan_options();
            $options = [];

            foreach ( $fields as $field_key => $field ) :
                if ( $field_key !== 'subscription_interval_length' ) :
                    $options[$field_key] = get_post_meta( $post->ID, $field_key, true );
                endif;
            endforeach;

            $period_data = get_post_meta( $post->ID, 'sasws_periods', true );
            $options['subscription_interval_length'] = $period_data ? json_decode( $period_data, true ) : [];

            wc_get_template(
                'managefield/options.php',
                array(
                    'fields' => $fields, 
                    'options' => $options
                ),
                'subscribe-and-save-for-woocommerce-subscription',
                SASWS_TEMPLATE_PATH
            );
        }

        /**
         * Renders Rule Description meta box (with WP editor).
         *
         * @param WP_Post $post Current post object.
         */
        public function render_rule_description_meta_box( $post ) {
            wp_nonce_field( 'sasws_rule_meta_box', 'sasws_rule_meta_nonce' );
            $description = get_post_meta( $post->ID, 'rule_description', true );
            ?>
            <div class="sasws-rule-description">
                <?php wp_editor( $description, 'rule_description', array(
                    'textarea_name' => 'sasws_settings[rule_description]',
                    'textarea_rows' => 15,
                ) ); ?>
            </div>
            <?php
        }

        /**
         * Renders Rule Type meta box.
         *
         * @param WP_Post $post Current post object.
         */
        public function render_rule_type_meta_box( $post ) {
            wp_nonce_field( 'sasws_rule_meta_box', 'sasws_rule_meta_nonce' );

            $rule_type = get_post_meta( $post->ID, 'sasws_rule_type', true ) ?: 'product';
            if ( empty( $rule_type ) && isset( $_GET['rule_type'] ) && isset( $_GET['sasws_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['sasws_nonce'] ) ), 'sasws_rule_type' ) ) :
                $rule_type = sanitize_text_field( wp_unslash( $_GET['rule_type'] ) );
            endif;
            $rule_type = $rule_type ?: 'product';

            wc_get_template(
                'managefield/rule-type.php',
                array( 'rule_type' => $rule_type ),
                'subscribe-and-save-for-woocommerce-subscription',
                SASWS_TEMPLATE_PATH
            );
        }

        /**
         * Checks if at least one Subscribe Plan exists.
         *
         * @return bool
         */
        public static function add_subscribe_plan() {
            $count = wp_count_posts( 'subscribe_plan' );
            return ! empty( $count ) && ! empty( $count->publish ) && intval( $count->publish ) > 0;
        }

        /**
         * Saves meta data for Subscribe Plan post type.
         *
         * @param int $post_id Post ID.
         */
        public function save_plan_meta( $post_id ) {
            $nonce = isset( $_POST['sasws_plan_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['sasws_plan_meta_nonce'] ) ) : '';
            if ( ! $nonce || ! wp_verify_nonce( $nonce, 'sasws_plan_meta_box' ) ) :
                return;
            endif;

            $post_data = isset( $_POST['sasws_settings'] ) && is_array( $_POST['sasws_settings'] )
                ? map_deep( wp_unslash( $_POST['sasws_settings'] ), 'sanitize_text_field' )
                : [];

            $fields      = SASWS_Data_Fields::plan_options();
            $flat_fields = ['plan_type', 'discount', 'expire_option', 'signup_fee', 'trial_duration', 'trial_period', 'status'];
            $periods     = ['day', 'week', 'month', 'year'];
            $subfields   = ['min', 'max', 'expire_min', 'expire_max'];

            foreach ( $flat_fields as $key ) :
                $value = isset( $post_data[$key] ) ? sanitize_text_field( wp_unslash( $post_data[$key] ) ) : ( $fields[$key]['default'] ?? '' );
                if ( $value !== '' ) :
                    update_post_meta( $post_id, $key, $value );
                else :
                    delete_post_meta( $post_id, $key );
                endif;
            endforeach;

            if ( isset( $fields['subscription_interval']['fields'] ) ) :
                foreach ( $fields['subscription_interval']['fields'] as $key => $field ) :
                    $value = isset( $post_data[$key] ) ? sanitize_text_field( wp_unslash( $post_data[$key] ) ) : ( $field['default'] ?? '' );
                    if ( $value !== '' ) :
                        update_post_meta( $post_id, $key, $value );
                    else :
                        delete_post_meta( $post_id, $key );
                    endif;
                endforeach;
            endif;

            foreach ( $periods as $period ) :
                $enabled = isset( $post_data[$period] ) && is_array( wp_unslash( $post_data[$period] ) ) && ! empty( wp_unslash( $post_data[$period] ) );
                update_post_meta( $post_id, "sasws_{$period}_enabled", $enabled ? '1' : '0' );

                foreach ( $subfields as $subfield ) :
                    $meta_key = "sasws_{$period}_{$subfield}";
                    $value = isset( $post_data[$period][$subfield] )
                        ? sanitize_text_field( wp_unslash( $post_data[$period][$subfield] ) )
                        : ( $fields['subscription_interval_length']['fields']["{$period}_{$subfield}"]['default'] ?? '' );

                    if ( $value !== '' ) :
                        update_post_meta( $post_id, $meta_key, $value );
                    else :
                        delete_post_meta( $post_id, $meta_key );
                    endif;
                endforeach;
            endforeach;

            if ( isset( $_POST['sasws_plan_status'] ) ) :
                $status = sanitize_text_field( wp_unslash( $_POST['sasws_plan_status'] ) );
                update_post_meta( $post_id, 'sasws_plan_status', $status );
            else :
                delete_post_meta( $post_id, 'sasws_plan_status' );
            endif;
        }

        /**
         * Saves meta data for Subscribe Rule post type.
         *
         * @param int $post_id Post ID.
         */
        public function save_rule_meta( $post_id ) {
            $nonce = isset( $_POST['sasws_rule_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['sasws_rule_meta_nonce'] ) ) : '';
            if ( ! $nonce || ! wp_verify_nonce( $nonce, 'sasws_rule_meta_box' ) ) :
                return;
            endif;
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            $post_data = isset( $_POST['sasws_settings'] ) && is_array( $_POST['sasws_settings'] ) ? wp_unslash( $_POST['sasws_settings'] ) : [];

            $rule_type = isset( $post_data['sasws_rule_type'] ) ? sanitize_text_field( wp_unslash( $post_data['sasws_rule_type'] ) ) : 'product';
            update_post_meta( $post_id, 'sasws_rule_type', $rule_type );

            if ( isset( $post_data['rule_description'] ) ) :
                $description = wp_kses_post( wp_unslash( $post_data['rule_description'] ) );
                update_post_meta( $post_id, 'rule_description', $description );
            else :
                delete_post_meta( $post_id, 'rule_description' );
            endif;

            if ( isset( $_POST['sasws_rule_status'] ) ) :
                $status = sanitize_text_field( wp_unslash( $_POST['sasws_rule_status'] ) );
                update_post_meta( $post_id, 'sasws_rule_status', $status );
            else :
                delete_post_meta( $post_id, 'sasws_rule_status' );
            endif;

            $json_fields = array(
                'sasws_selected_plan' => 'sanitize_text_field',
                'products'            => 'absint',
                'categories'          => 'absint',
                'users'               => 'absint',
                'user_roles'          => 'sanitize_text_field',
            );

            foreach ( $json_fields as $key => $sanitize_callback ) :
                if ( isset( $post_data[$key] ) && is_array( wp_unslash( $post_data[$key] ) ) ) :
                    $cleaned = array_map( $sanitize_callback, wp_unslash( $post_data[$key] ) );
                    update_post_meta( $post_id, $key, $cleaned );
                else :
                    delete_post_meta( $post_id, $key );
                endif;
            endforeach;

            $single_fields = array(
                'product_filter'   => 'sanitize_text_field',
                'user_filter'      => 'sanitize_text_field',
                'minimum_subtotal' => 'floatval',
                'maximum_subtotal' => 'floatval',
            );

            foreach ( $single_fields as $key => $sanitize_callback ) :
                if ( isset( $post_data[$key] ) && $post_data[$key] !== '' ) :
                    $value = call_user_func( $sanitize_callback, wp_unslash( $post_data[$key] ) );
                    if ( in_array( $key, ['minimum_subtotal', 'maximum_subtotal'] ) ) :
                        $value = max( 0, $value );
                    endif;
                    update_post_meta( $post_id, $key, $value );
                else :
                    delete_post_meta( $post_id, $key );
                endif;
            endforeach;
        }

    }

endif;