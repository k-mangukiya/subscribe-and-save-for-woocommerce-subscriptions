<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<table class="form-table">
    <tbody>
        <tr>
            <select name="<?php echo esc_attr( $field_key ); ?>" id="<?php echo esc_attr( $field_key ); ?>" class="widefat">
                <option value="active" <?php selected( $status, 'active' ); ?>>
                    <?php esc_html_e( 'Active', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
                </option>
                <option value="inactive" <?php selected( $status, 'inactive' ); ?>>
                    <?php esc_html_e( 'Inactive', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
                </option>
            </select>
        </tr>
    </tbody>
</table>