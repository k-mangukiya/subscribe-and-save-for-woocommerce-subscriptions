<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="sasws-rules-page">
    <table class="form-table">
        <tbody>
            <tr class="heading">
                <th>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=spiderwares-sasws&tab=plans-and-rules-setting&rule_type=product')); ?>" class="sasws-heading sasws-create-rule-btn">
                        <?php esc_html_e('Product Subscribe Rules', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                    </a> |
                    <a class="sasws-cart-rules-link" href="<?php echo esc_url(admin_url('admin.php?page=spiderwares-sasws&tab=plans-and-rules-setting&rule_type=cart')); ?>">
                        <?php esc_html_e('Cart Subscribe Rules', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                    </a>
                </th>
            </tr>

            <tr>
                <td class="sasws-rules-heading">
                    <h1>
                        <?php
                        echo $rule_type === 'cart'
                            ? esc_html__('Cart Subscribe Rules', 'subscribe-and-save-for-woocommerce-subscription')
                            : esc_html__('Product Subscribe Rules', 'subscribe-and-save-for-woocommerce-subscription');
                        ?>
                    </h1>
                    <div class="sasws-add-rule-btn">
                        <a href="post-new.php?post_type=subscribe_rule&rule_type=<?php echo esc_attr($rule_type); ?>" class="button sasws-create-rule-btn">
                            <?php esc_html_e('Add Rule', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                        </a>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=spiderwares-sasws')); ?>" class="button button-primary">
                            <?php esc_html_e('Back to settings', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                        </a>
                        <hr class="wp-header-end">
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="sasws-empty-state">
                        <p class="sasws-empty-description">
                            <?php
                            echo $rule_type === 'cart'
                                ? esc_html__('Cart subscribe rules are a way to create flexible product level subscribe configuration for your customers. They will appear here once created.', 'subscribe-and-save-for-woocommerce-subscription')
                                : esc_html__('Product subscribe rules are a way to create flexible product level subscribe configuration for your customers. They will appear here once created.', 'subscribe-and-save-for-woocommerce-subscription');
                            ?>
                        </p>

                        <div class="sasws-empty-actions">
                            <?php if ( ! SASWS_CPT_Admin_Management::add_subscribe_plan() ) : ?>
                                <a href="post-new.php?post_type=subscribe_plan" class="button button-primary">
                                    <?php esc_html_e('Create your first subscribe plan', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                                </a>
                                <a href="#" class="button sasws-create-rule-btn disabled">
                                    <?php 
                                        echo $rule_type === 'cart'
                                            ? esc_html__('Create your first cart subscribe rule', 'subscribe-and-save-for-woocommerce-subscription')
                                            : esc_html__('Create your first product subscribe rule', 'subscribe-and-save-for-woocommerce-subscription');
                                    ?>
                                </a>
                            <?php else : ?>
                                <a href="post-new.php?post_type=subscribe_rule&rule_type=<?php echo esc_attr($rule_type); ?>" class="button button-primary sasws-create-rule-btn">
                                    <?php 
                                        echo $rule_type === 'cart' 
                                            ? esc_html__('Create your first cart subscribe rule', 'subscribe-and-save-for-woocommerce-subscription') 
                                            : esc_html__('Create your first product subscribe rule', 'subscribe-and-save-for-woocommerce-subscription'); 
                                    ?>
                                </a>

                            <?php endif; ?>
                        </div>

                        <div id="sasws-alert-modal" style="display:none;" class="sasws-modal-overlay">
                            <div class="sasws-modal-box">
                                <p class="sasws-modal-message"></p>
                                <button type="button" class="button sasws-close-btn">OK</button>
                            </div>
                        </div>

                    </div>
                </td>
            </tr>

        </tbody>
    </table>
</div>
