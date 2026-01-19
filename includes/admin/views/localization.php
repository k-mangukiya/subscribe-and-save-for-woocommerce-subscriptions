<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<div class="sasws_localization_settings">
    <form method="post" action="options.php">
         <?php settings_fields( 'sasws_settings' ); ?>
        <table class="form-table">
            <tr class="heading">
                <th colspan="2">
                    <?php echo esc_html__( 'Subscribe & Save Labels', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
                </th>
            </tr>
            <tr>
                <?php
                $options = get_option( 'sasws_settings', array() ); 
                    wc_get_template(
                        'managefield/options.php',
                        array(
                            'fields'  => $fields,
                            'options' => $options,
                        ),
                        'subscribe-and-save-for-woocommerce-subscription',
                        SASWS_TEMPLATE_PATH
                    );
                ?>
            </tr>

            <tr class="submit">
                <th colspan="2"><?php submit_button(); ?></th>
            </tr>
        </table>
    </form>
</div>
