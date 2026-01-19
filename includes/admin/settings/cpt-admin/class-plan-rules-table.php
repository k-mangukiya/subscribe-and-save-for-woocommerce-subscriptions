<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'SASWS_CPT_Custom_Table' ) ) :

    /**
     * Class SASWS_CPT_Custom_Table
     *
     * Handles custom columns, sortable columns, and slug updates
     * for Plans and Rules post types in the WordPress admin.
     */
    class SASWS_CPT_Custom_Table {

        /**
         * Hooks into WordPress filters and actions to:
         */
        public function __construct() {
            add_filter( 'manage_subscribe_plan_posts_columns', [ $this, 'add_subscribe_plan_columns' ] );
            add_action( 'manage_subscribe_plan_posts_custom_column', [ $this, 'render_subscribe_plan' ], 10, 2 );
            add_filter( 'manage_edit-subscribe_plan_sortable_columns', [ $this, 'set_plan_sortable_columns' ] );
            add_filter( 'manage_subscribe_rule_posts_columns', [ $this, 'add_subscribe_rule_columns' ] );
            add_action( 'manage_subscribe_rule_posts_custom_column', [ $this, 'render_subscribe_rule' ], 10, 2 );
            add_filter( 'manage_edit-subscribe_rule_sortable_columns', [ $this, 'set_rule_sortable_columns' ] );
            add_filter( 'wp_insert_post_data', [ $this, 'update_post_slug' ], 10, 2 );
        }

        /**
         * Add custom columns to Subscribe Plan list table.
         *
         * @param array $columns Existing columns.
         * @return array Modified columns.
         */
        public function add_subscribe_plan_columns( $columns ) {
            $new_columns = [];
            foreach ( $columns as $key => $label ) :
                $new_columns[$key] = $label;
                if ( $key === 'title' ) :
                    $new_columns['status'] = esc_html__( 'Status', 'subscribe-and-save-for-woocommerce-subscription' );
                    $new_columns['plan_type'] = esc_html__( 'Plan Type', 'subscribe-and-save-for-woocommerce-subscription' );
                    $new_columns['slug'] = esc_html__( 'Slug', 'subscribe-and-save-for-woocommerce-subscription' );
                endif;
            endforeach;
            return $new_columns;
        }

        /**
         * Add custom columns to Subscribe Rule list table.
         *
         * @param array $columns Existing columns.
         * @return array Modified columns.
         */
        public function add_subscribe_rule_columns( $columns ) {
            $new_columns = [];
            foreach ( $columns as $key => $label ) :
                $new_columns[$key] = $label;
                if ( $key === 'title' ) :
                    $new_columns['status']          = esc_html__( 'Status', 'subscribe-and-save-for-woocommerce-subscription' );
                    $new_columns['selected_plans']  = esc_html__( 'Selected Plans', 'subscribe-and-save-for-woocommerce-subscription' );
                    $new_columns['rule_type']       = esc_html__( 'Rule Type', 'subscribe-and-save-for-woocommerce-subscription' );
                    $new_columns['slug']            = esc_html__( 'Slug', 'subscribe-and-save-for-woocommerce-subscription' );
                endif;
            endforeach;
            return $new_columns;
        }

        /**
         * Render custom column content for Subscribe Plan.
         *
         * @param string $column  Column name.
         * @param int    $post_id Post ID.
         */
        public function render_subscribe_plan( $column, $post_id ) {
            switch ( $column ) :
                case 'status':
                    $status = get_post_meta( $post_id, 'sasws_plan_status', true );
                    echo $status ? '<span class="sasws-status-badge sasws-status-' . esc_attr( $status ) . '">' . esc_html( ucfirst( $status ) ) . '</span>' : '—';
                    break;
                case 'plan_type':
                    $plan_type = get_post_meta( $post_id, 'plan_type', true );
                    $fields = class_exists('SASWS_Data_Fields') ? SASWS_Data_Fields::plan_options() : [];
                    $label = isset($fields['plan_type']['options'][$plan_type]) ? $fields['plan_type']['options'][$plan_type] : '—';
                    echo esc_html( $label );
                    break;
                case 'slug':
                    $post = get_post( $post_id );
                    echo esc_html( $post->post_name ?: '—' );
                    break;
            endswitch;
        }

        /**
         * Render custom column content for Subscribe Rule.
         *
         * @param string $column  Column name.
         * @param int    $post_id Post ID.
         */
        public function render_subscribe_rule( $column, $post_id ) {
            switch ( $column ) :
                case 'status':
                    $status = get_post_meta( $post_id, 'sasws_rule_status', true );
                    echo $status ? '<span class="sasws-status-badge sasws-status-' . esc_attr( $status ) . '">' . esc_html( ucfirst( $status ) ) . '</span>' : '—';
                    break;
                case 'rule_type':
                    $rule_type = get_post_meta( $post_id, 'sasws_rule_type', true );
                    $label = $rule_type ? esc_html( ucfirst( $rule_type ) ) : '—';
                    echo esc_html( $label );
                    break;
                case 'selected_plans':
                    $selected_plans = get_post_meta( $post_id, 'sasws_selected_plan', true );
                    if ( ! empty( $selected_plans ) && is_array( $selected_plans ) ) :
                        echo '<ul class="sasws-selected-plans">';
                        foreach ( $selected_plans as $plan_id ) :
                            $plan_title = get_the_title( $plan_id );
                            if ( $plan_title ) :
                                echo '<li class="sasws-plan-item"> ' . esc_html( $plan_title ) . '</li>';
                            endif;
                        endforeach;
                        echo '</ul>';
                    else :
                        echo '—';
                    endif;
                    break;
                case 'slug':
                    $post = get_post( $post_id );
                    echo esc_html( $post->post_name ?: '—' );
                    break;
            endswitch;
        }

         /**
         * Set sortable columns for Subscribe Plan table.
         *
         * @param array $columns Existing sortable columns.
         * @return array Modified sortable columns.
         */
        public function set_plan_sortable_columns( $columns ) {
            $columns['status'] = 'sasws_plan_status';
            $columns['plan_type'] = 'plan_type';
            $columns['slug'] = 'post_name';
            return $columns;
        }

        /**
         * Set sortable columns for Subscribe Rule table.
         *
         * @param array $columns Existing sortable columns.
         * @return array Modified sortable columns.
         */
        public function set_rule_sortable_columns( $columns ) {
            $columns['status'] = 'sasws_rule_status';
            $columns['rule_type'] = 'sasws_rule_type';
            $columns['slug'] = 'post_name';
            return $columns;
        }

        /**
         * Auto-update the post slug based on the title.
         *
         * Runs when saving Subscribe Plan or Subscribe Rule posts.
         *
         * @param array $data    Sanitized post data.
         * @param array $postarr Raw post data.
         * @return array Modified post data.
         */
        public function update_post_slug( $data, $postarr ) {
            if ( in_array( $data['post_type'], [ 'subscribe_plan', 'subscribe_rule' ], true ) ) :
                $data['post_name'] = sanitize_title( $data['post_title'] );
            endif;
            return $data;
        }
    }

endif;