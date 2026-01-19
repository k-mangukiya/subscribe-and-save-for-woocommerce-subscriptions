<?php 
if ( ! defined( 'ABSPATH' ) ) exit; 
/**
 * Group field html
 */
?>

<?php if ( $field_Key === 'subscription_interval_length' ) : ?>
    <td colspan="2" class="sasws-group-field">
        <div class="sasws-interval-wrapper widefat striped">
                <div class="sasws-interval-header">
                    <div class="sasws-interval-col">
                        <?php echo isset( $field['headers']['period'] ) ? esc_html( $field['headers']['period'] ) : ''; ?>
                    </div>
                    <div class="sasws-interval-col">
                        <?php echo isset( $field['headers']['interval'] ) ? esc_html( $field['headers']['interval'] ) : ''; ?>
                    </div>
                    <div class="sasws-interval-col">
                        <?php echo isset( $field['headers']['expire'] ) ? esc_html( $field['headers']['expire'] ) : ''; ?>
                    </div>
                </div>

            <?php foreach ( $field['fields'] as $key => $sub_field ) :
                if ( $sub_field['field_type'] === 'checkbox' ) :
                    $period    = sanitize_key( $key );
                    $enabled   = get_post_meta( get_the_ID(), "sasws_{$period}_enabled", true );
                    if ( $enabled === '' ) :
                        $enabled = $field['fields'][$period]['default'] ?? '1';
                    endif;
                    $min_label = $field['fields']["{$period}_min"]['label'] ?? esc_html__( 'Min', 'subscribe-and-save-for-woocommerce-subscription' );
                    $max_label = $field['fields']["{$period}_max"]['label'] ?? esc_html__( 'Max', 'subscribe-and-save-for-woocommerce-subscription' );
            ?>
                <div class="sasws-interval-row">
                    <!-- Period Checkbox -->    
                    <div class="sasws-interval-col period">
                        <div class="sasws-checkbox-field">
                            <?php foreach ( $sub_field['options'] as $optionKey => $optionLabel ) : ?>
                                <label>
                                    <input 
                                        type="checkbox" 
                                        name="sasws_settings[<?php echo esc_attr( $period ); ?>][enabled]"
                                        value="1"
                                        <?php checked( $enabled, '1' ); ?>
                                        id="<?php echo esc_attr( $period . '_' . $optionKey ); ?>"
                                        class="sasws-period-checkbox"
                                        data-period="<?php echo esc_attr( $period ); ?>"
                                    >
                                    <?php echo esc_html( $optionLabel ); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Interval Column -->
                    <div class="sasws-interval-col interval">
                        <div class="sasws-interval-inputs" data-inputs-for="<?php echo esc_attr( $period ); ?>">
                            <div class="sasws-group-select">
                                <label><strong><?php echo esc_html( $min_label ); ?></strong></label><br>
                                <select name="sasws_settings[<?php echo esc_attr( $period ); ?>][min]" class="sasws-period-field">
                                    <?php foreach ( $field['fields']["{$period}_min"]['options'] as $opt_val => $opt_label ) : ?>
                                        <?php
                                            $meta_min = get_post_meta( get_the_ID(), "sasws_{$period}_min", true );
                                            if ( $meta_min === '' ) :
                                                $meta_min = $field['fields']["{$period}_min"]['default'] ?? '';
                                            endif;
                                        ?>
                                        <option value="<?php echo esc_attr( $opt_val ); ?>" <?php selected( $meta_min, $opt_val ); ?>>

                                            <?php echo esc_html( $opt_label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div><br>
                            <div class="sasws-group-select">
                                <label><strong><?php echo esc_html( $max_label ); ?></strong></label><br>
                                <select name="sasws_settings[<?php echo esc_attr( $period ); ?>][max]" class="sasws-period-field">
                                    <?php foreach ( $field['fields']["{$period}_max"]['options'] as $opt_val => $opt_label ) : ?>
                                        <?php
                                            $meta_max = get_post_meta( get_the_ID(), "sasws_{$period}_max", true );
                                            if ( $meta_max === '' ) :
                                                $meta_max = $field['fields']["{$period}_max"]['default'] ?? '';
                                            endif;
                                        ?>
                                        <option value="<?php echo esc_attr( $opt_val ); ?>" <?php selected( $meta_max, $opt_val ); ?>>

                                            <?php echo esc_html( $opt_label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Expire Column -->
                    <div class="sasws-interval-col expire">
                        <div class="sasws-interval-inputs" data-inputs-for="<?php echo esc_attr( $period ); ?>">
                            <div class="sasws-group-select">
                                <label><strong><?php esc_html_e( 'Min', 'subscribe-and-save-for-woocommerce-subscription' ); ?></strong></label><br>
                                <select name="sasws_settings[<?php echo esc_attr( $period ); ?>][expire_min]" class="sasws-period-field">
                                    <?php foreach ( $field['fields']["{$period}_expire_min"]['options'] as $opt_val => $opt_label ) : ?>
                                        <?php
                                            $meta_expire_min = get_post_meta( get_the_ID(), "sasws_{$period}_expire_min", true );
                                            if ( $meta_expire_min === '' ) :
                                                $meta_expire_min = $field['fields']["{$period}_expire_min"]['default'] ?? '';
                                            endif;
                                        ?>
                                        <option value="<?php echo esc_attr( $opt_val ); ?>" <?php selected( $meta_expire_min, $opt_val ); ?>>

                                            <?php echo esc_html( $opt_label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div><br>
                            <div class="sasws-group-select">
                                <label><strong><?php esc_html_e( 'Max', 'subscribe-and-save-for-woocommerce-subscription' ); ?></strong></label><br>
                                <select name="sasws_settings[<?php echo esc_attr( $period ); ?>][expire_max]" class="sasws-period-field">
                                    <?php foreach ( $field['fields']["{$period}_expire_max"]['options'] as $opt_val => $opt_label ) : ?>
                                        <?php
                                            $meta_expire_max = get_post_meta( get_the_ID(), "sasws_{$period}_expire_max", true );
                                            if ( $meta_expire_max === '' ) :
                                                $meta_expire_max = $field['fields']["{$period}_expire_max"]['default'] ?? '';
                                            endif;
                                        ?>
                                        <option value="<?php echo esc_attr( $opt_val ); ?>" <?php selected( $meta_expire_max, $opt_val ); ?>>

                                            <?php echo esc_html( $opt_label ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
    </td>
<?php else : ?>
    <td colspan="2" class="sasws-group-field">
        <div class="sasws-group-inputs">
            <?php foreach ( $field['fields'] as $sub_key => $sub_field ) :
                $sub_field_type = $sub_field['field_type'] ?? 'text';
                $field_value    = get_post_meta( get_the_ID(), $sub_key, true );
                $name_attr      = 'sasws_settings[' . esc_attr( $sub_key ) . ']';
            ?>
                <?php if ( $sub_field_type === 'number' ) : ?>
                    <input 
                        type="number" 
                        name="<?php echo esc_attr( $name_attr ); ?>" 
                        value="<?php echo esc_attr( $field_value ); ?>" 
                        placeholder="<?php echo esc_attr( $sub_field['placeholder'] ?? '' ); ?>"
                        min="<?php echo esc_attr( $sub_field['min'] ?? '0' ); ?>"
                        class="sasws-number"
                    />
                <?php elseif ( $sub_field_type === 'select' && isset( $sub_field['options'] ) ) : ?>
                    <select name="<?php echo esc_attr( $name_attr ); ?>" class="sasws-select">
                        <?php foreach ( $sub_field['options'] as $opt_value => $opt_label ) : ?>
                            <option value="<?php echo esc_attr( $opt_value ); ?>" <?php selected( $field_value, $opt_value ); ?>>
                                <?php echo esc_html( $opt_label ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </td>
<?php endif; ?>
