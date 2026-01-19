<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<table class="form-table">
    <tbody>
        <tr>
            <select name="sasws_settings[sasws_rule_type]" class="widefat">
                <option value="product" <?php selected( $rule_type, 'product' ); ?>>
                    <?php echo esc_html_e( 'Product Rule', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                </option>
                <option value="cart" <?php selected( $rule_type, 'cart' ); ?>>
                    <?php echo esc_html_e( 'Cart Rule', 'subscribe-and-save-for-woocommerce-subscription'); ?>
                </option>
            </select>
        </tr>
    </tbody>
</table>

