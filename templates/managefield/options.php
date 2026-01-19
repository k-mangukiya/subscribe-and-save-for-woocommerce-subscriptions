<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="sasws_wrap">
    <table class="form-table">
        <?php foreach ( $fields as $field_Key => $field ) : 
            $field_Val = isset( $options[ $field_Key ] ) ? $options[ $field_Key ] : ( $field['default'] ?? '' );
            $row_class = isset( $field['class'] ) ? $field['class'] : '';
        ?>
            <tr class="<?php echo esc_attr( $row_class ); ?>">
                <th scope="row">
                   <label for="<?php echo esc_attr( $field_Key ); ?>">
                        <?php echo esc_html( isset( $field['label'] ) ? $field['label'] : ( $field['name'] ?? '' ) ); ?>
                    </label>
                </th>
                <td>
                    <?php 
                    switch ( $field['field_type'] ) :

                        case 'select':
                            wc_get_template(
                                'fields/select-field.php',
                                array(
                                    'field'     => $field,
                                    'field_Val' => $field_Val,
                                    'field_Key' => $field_Key,
                                ),
                                'subscribe-and-save-for-woocommerce-subscription',
                                SASWS_TEMPLATE_PATH
                            );
                            break;

                        case 'number':
                            wc_get_template(
                                'fields/number-field.php',
                                array(
                                    'field'     => $field,
                                    'field_Val' => $field_Val,
                                    'field_Key' => $field_Key,
                                ),
                                'subscribe-and-save-for-woocommerce-subscription',
                                SASWS_TEMPLATE_PATH
                            );
                            break;

                        case 'group':
                            wc_get_template(
                                'fields/group-field.php',
                                array(
                                    'field'     => $field,
                                    'field_Val' => $field_Val,
                                    'field_Key' => $field_Key,
                                ),
                                'subscribe-and-save-for-woocommerce-subscription',
                                SASWS_TEMPLATE_PATH
                            );
                            break;

                        case 'text':
                        default:
                            wc_get_template(
                                'fields/text-field.php',
                                array(
                                    'field'     => $field,
                                    'field_Val' => $field_Val,
                                    'field_Key' => $field_Key,
                                ),
                                'subscribe-and-save-for-woocommerce-subscription',
                                SASWS_TEMPLATE_PATH
                            );
                            break;

                    endswitch;
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>