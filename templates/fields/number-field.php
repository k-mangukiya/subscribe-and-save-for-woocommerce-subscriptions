<?php 
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Number field HTML
 */
?>
<td>
    <input 
        type="number" 
        name="sasws_settings[<?php echo esc_attr( $field_Key ); ?>]" 
        value="<?php echo esc_attr( $field_Val ); ?>"
        class="sasws-input"
        <?php if ( ! empty( $field['placeholder'] ) ) : ?>
            placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
        <?php endif; ?>
        <?php if ( isset( $field['min'] ) ) : ?>
            min="<?php echo esc_attr( $field['min'] ); ?>"
        <?php endif; ?>
        <?php if ( isset( $field['max'] ) ) : ?>
            max="<?php echo esc_attr( $field['max'] ); ?>"
        <?php endif; ?>
        <?php if ( isset( $field['step'] ) ) : ?>
            step="<?php echo esc_attr( $field['step'] ); ?>"
        <?php endif; ?>
    >
    
    <?php if ( ! empty( $field['description'] ) ) : ?><p class="description"><?php echo esc_html( $field['description'] ); ?></p><?php endif; ?>
</td>
