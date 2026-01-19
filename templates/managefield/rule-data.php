<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="sasws-tabs-wrapper">
    <ul class="sasws-tabs">
        <li class="active" data-tab="general">
            <img src="<?php echo esc_url( SASWS_URL . 'assets/img/home.svg' ); ?>" alt="General Icon" class="sasws-tab-icon"/>
            <p><?php esc_html_e( 'General', 'subscribe-and-save-for-woocommerce-subscription' ); ?></p>
        </li>
        <li data-tab="criteria">
            <img src="<?php echo esc_url( SASWS_URL . 'assets/img/criteria.svg' ); ?>" alt="Criteria Icon" class="sasws-tab-icon"/>
            <p><?php esc_html_e( 'Criteria', 'subscribe-and-save-for-woocommerce-subscription' ); ?></p>
        </li>
    </ul>

    <!-- General Tab -->
    <div class="sasws-tab-content active" id="sasws-tab-general">
        <p>
            <label><?php esc_html_e( 'Subscribe Plans', 'subscribe-and-save-for-woocommerce-subscription' ); ?></label>
            <select name="sasws_settings[sasws_selected_plan][]" multiple class="sasws-select2">
                <?php foreach ( $plans as $plan ) : ?>
                    <option value="<?php echo esc_attr( $plan->ID ); ?>" <?php selected( in_array( $plan->ID, $selected_plan ) ); ?>>
                        <?php echo esc_html( $plan->post_title ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=subscribe_plan' ) ); ?>" target="_blank">
                <?php esc_html_e( 'Create or Edit a Subscribe Plan→', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
            </a>
        </p>
    </div>

    <!-- Criteria Tab -->
    <div class="sasws-tab-content" id="sasws-tab-criteria">
        <!-- Product Filter Section -->
        <div class="sasws-product-filter-section">
            <p>
                <label><?php esc_html_e('Product Filter', 'subscribe-and-save-for-woocommerce-subscription'); ?></label><br>
                <select name="sasws_settings[product_filter]" class="sasws_product_filter sasws-select-field" data-hide=".sasws-product-fields" data-show=".sasws-<?php echo esc_attr($product_filter); ?>">
                    <?php foreach ($product_options as $value => $label): ?>
                        <option value="<?php echo esc_attr($value); ?>" data-show=".sasws-<?php echo esc_attr($value); ?>" <?php selected($product_filter, $value); ?>>
                            <?php echo esc_html($label); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

            <!-- Select Products -->
            <div class="sasws-product-fields sasws-include_products sasws-exclude_products" style="display:none;">
                <label><?php esc_html_e('Select Products', 'subscribe-and-save-for-woocommerce-subscription'); ?></label>
                <select name="sasws_settings[products][]" class="sasws-select2 sasws-select-products" multiple>
                    <?php foreach ($all_products as $product): ?>
                        <option value="<?php echo esc_attr($product->get_id()); ?>" <?php selected(in_array($product->get_id(), $products)); ?>>
                            <?php echo esc_html($product->get_name()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Select Categories -->
            <div class="sasws-product-fields sasws-include_categories sasws-exclude_categories" style="display:none;">
                <label><?php esc_html_e('Select Product Categories', 'subscribe-and-save-for-woocommerce-subscription'); ?></label>
                <select name="sasws_settings[categories][]" class="sasws-select2 sasws-select-categories" multiple>
                    <?php foreach ($all_categories as $category): ?>
                        <option value="<?php echo esc_attr($category->term_id); ?>" <?php selected(in_array($category->term_id, $categories)); ?>>
                            <?php echo esc_html($category->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- User Filter -->
        <p>
            <label><?php esc_html_e('User Filter', 'subscribe-and-save-for-woocommerce-subscription'); ?></label><br>
            <select name="sasws_settings[user_filter]" class="sasws_user_filter sasws-select-field" data-hide=".sasws-user-fields" data-show=".sasws-<?php echo esc_attr($user_filter); ?>">
                <?php foreach ($user_options as $value => $label): ?>
                    <option value="<?php echo esc_attr($value); ?>" data-show=".sasws-<?php echo esc_attr($value); ?>" <?php selected($user_filter, $value); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <!-- Include / Exclude Users -->
        <div class="sasws-user-fields sasws-include_users sasws-exclude_users" style="display:none;">
            <label><?php esc_html_e('Select Users', 'subscribe-and-save-for-woocommerce-subscription'); ?></label>
            <select name="sasws_settings[users][]" class="sasws-select2 sasws-select-users" multiple>
                <?php foreach ($all_users as $user): ?>
                    <option value="<?php echo esc_attr($user->ID); ?>" <?php selected(in_array($user->ID, $selected_users)); ?>>
                        <?php echo esc_html($user->display_name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Include / Exclude User Roles -->
        <div class="sasws-user-fields sasws-include_user_roles sasws-exclude_user_roles" style="display:none;">
            <label><?php esc_html_e('Select User Roles', 'subscribe-and-save-for-woocommerce-subscription'); ?></label>
            <select name="sasws_settings[user_roles][]" class="sasws-select2 sasws-select-user-roles" multiple>
                <?php foreach ($all_roles as $role_key => $role_name): ?>
                    <option value="<?php echo esc_attr($role_key); ?>" <?php selected(in_array($role_key, $user_roles)); ?>>
                        <?php echo esc_html($role_name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="sasws-subtotal-section" style="display:none;">
            <p>
                <label><?php esc_html_e('Minimum Subtotal', 'subscribe-and-save-for-woocommerce-subscription'); ?></label><br>
                <input 
                    type="number" 
                    name="sasws_settings[minimum_subtotal]" 
                    class="sasws-subtotal-field" 
                    value="<?php echo esc_attr( isset( $fields['minimum_subtotal'] ) ? $fields['minimum_subtotal'] : '' ); ?>"  
                    min="0" 
                    step="1"
                />
            </p>
            <p>
                <label><?php esc_html_e('Maximum Subtotal', 'subscribe-and-save-for-woocommerce-subscription'); ?></label><br>
                <input 
                    type="number" 
                    name="sasws_settings[maximum_subtotal]" 
                    class="sasws-subtotal-field" 
                    value="<?php echo esc_attr( isset( $fields['maximum_subtotal'] ) ? $fields['maximum_subtotal'] : '' ); ?>" 
                    min="0" 
                    step="1"
                />
            </p>
        </div>
    </div>
</div>