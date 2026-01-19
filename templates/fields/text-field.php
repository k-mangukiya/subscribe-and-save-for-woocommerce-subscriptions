<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Text field HTML
 */
?>
<td>
    <input type="text"
           name="sasws_settings[<?php echo esc_attr( $field_Key ); ?>]"
           value="<?php echo esc_attr( $field_Val ); ?>"
           class="sasws-text" />

    <?php if ( ! empty( $field['description'] ) ) : ?><p class="description"><?php echo esc_html( $field['description'] ); ?></p><?php endif; ?>
</td>
