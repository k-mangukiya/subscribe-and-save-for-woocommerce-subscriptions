<?php 
if ( ! defined( 'ABSPATH' ) ) exit; 

$selected_plan_id    = isset($args['selected_plan_id']) ? $args['selected_plan_id'] : ''; ?>

<div class="sasws-subscription-options sasws-<?php echo esc_attr( $option_type ); ?>">
    <?php foreach ( [ 'purchase' => $purchase_label, 'subscribe' => $subscribe_label ] as $value => $label ) : ?>
        <label class="sasws-option-label">
            <input type="radio"
                   class="sasws-subscribe-radio"
                   name="sasws_<?php echo esc_attr( $option_type ); ?>_option"
                   value="<?php echo esc_attr( $value ); ?>"
                   <?php
                       checked( $default_option, $value );
                       if ( $subscribe === 'mandatory' && $value === 'subscribe' ) echo ' checked';
                       if ( $selected_plan_id && $value === 'subscribe' ) echo ' checked';
                   ?>
                   data-target="#<?php echo esc_attr( $billing_options_id ); ?>">
            <span><?php echo esc_html( $label ); ?></span>
        </label>
    <?php endforeach; ?>
</div>

<div class="sasws-billing-options" id="<?php echo esc_attr( $billing_options_id ); ?>" style="<?php echo $selected_plan_id ? 'display:block;' : 'display:none;'; ?>">
    <div class="sasws-billing-list">
        <ul class="sasws-billing-fields">

            <!-- Plan Selection -->
            <li class="sasws-billing-field">
                <div class="sasws-label">
                    <label><?php echo esc_html( $billing_plan_label ); ?></label>
                </div>

                <div class="sasws-field">
                    <select class="sasws-plan-select" name="<?php echo esc_attr( $billing_plan_name ); ?>"
                            data-discount-label="<?php echo esc_attr( $billing_discount_label ); ?>"
                            data-product-price="<?php echo esc_attr( $product_price ); ?>"
                            data-currency="<?php echo esc_attr( $currency ); ?>">
                        <option value=""><?php esc_html_e( 'Select a plan', 'subscribe-and-save-for-woocommerce-subscription' ); ?></option>
                        <?php if ( ! empty( $plans ) ) :
                            foreach ( $plans as $plan ) :
                                $plan_id       = $plan->ID;
                                $title         = get_the_title( $plan_id );
                                $discount      = floatval( $plan->discount );
                                $signup_fee    = floatval( $plan->signup_fee );
                                $plan_type     = $plan->plan_type;
                                $interval_freq = $plan->interval_freq;
                                $interval_unit = $plan->interval_unit;
                                $expire_option = $plan->expire_option;
                                $label_text    = $plan->label_text;
                                $price_text    = $plan->price_text;
                                $plan_periods  = isset( $plan->periods ) ? $plan->periods : [];
                                $trial_duration = floatval( $plan->trial_duration );
                                $trial_period  = $plan->trial_period;
                        ?>
                            <option value="<?php echo esc_attr( $plan_id ); ?>"
                                    data-discount="<?php echo esc_attr( $discount ); ?>"
                                    data-signup-fee="<?php echo esc_attr( $signup_fee ); ?>"
                                    data-plan-type="<?php echo esc_attr( $plan_type ); ?>"
                                    data-label-text="<?php echo esc_attr( $label_text ); ?>"
                                    data-price-text="<?php echo esc_attr( $price_text ); ?>"
                                    data-interval-freq="<?php echo esc_attr( $interval_freq ); ?>"
                                    data-interval-unit="<?php echo esc_attr( $interval_unit ); ?>"
                                    data-expire-option="<?php echo esc_attr( $expire_option ); ?>"
                                    data-periods="<?php echo esc_attr( json_encode( $plan_periods ) ); ?>"
                                    data-trial-duration="<?php echo esc_attr( $trial_duration ); ?>"
                                    data-trial-period="<?php echo esc_attr( $trial_period ); ?>"
                                    <?php selected( $selected_plan_id, $plan_id ); ?>
                                >
                                <?php echo esc_html( $title ); ?>
                            </option>
                        <?php endforeach; else : ?>
                            <option disabled><?php esc_html_e( 'No Periods available', 'subscribe-and-save-for-woocommerce-subscription' ); ?></option>
                        <?php endif; ?>
                    </select>
                    <div class="sasws-plan-discount" style="display: none;">
                        <?php echo esc_html( $label_text ); ?>
                    </div>
                </div>
            </li>

            <!-- Interval -->
            <li class="sasws-billing-field">
                <div class="sasws-label">
                    <label class="sasws-billing-interval-label"><?php echo esc_html( $billing_interval_label ); ?></label>
                </div>
                <div class="sasws-field">
                    <?php foreach ( $interval as $field_key => $options ) :
                        $period_key = str_replace( '_min', '', $field_key );
                    ?>
                        <select class="sasws-interval-select"
                                name="sasws_<?php echo esc_attr( $field_key ); ?>"
                                data-interval-for="<?php echo esc_attr( $period_key ); ?>">
                            <?php foreach ( $options as $value => $label ) : ?>
                                <option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endforeach; ?>
                </div>
            </li>

            <!-- Billing Period -->
            <li class="sasws-billing-field">
                <div class="sasws-label">
                    <label class="sasws-billing-period-label"><?php echo esc_html( $billing_period_label ); ?></label>
                </div>
                <div class="sasws-field">
                    <select class="sasws-period-select">
                        <?php foreach ( $periods as $period_key => $period_label ) : ?>
                            <option value="<?php echo esc_attr( $period_key ); ?>"><?php echo esc_html( $period_label ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </li>

            <!-- Expiration -->
            <li class="sasws-billing-field">
                <div class="sasws-label">
                    <label class="sasws-billing-expiration-label"><?php echo esc_html( $billing_expire_label ); ?></label>
                </div>
                <div class="sasws-field">
                    <?php foreach ( $expire as $field_key => $options ) :
                        $period_key = str_replace( '_expire_min', '', $field_key );
                    ?>
                        <select class="sasws-expire-select"
                                name="sasws_<?php echo esc_attr( $field_key ); ?>"
                                data-expire-for="<?php echo esc_attr( $period_key ); ?>">
                            <option value="never" selected><?php esc_html_e( 'Never exprire', 'subscribe-and-save-for-woocommerce-subscription' ); ?></option>
                            <?php foreach ( $options as $value => $label ) : ?>
                                <option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endforeach; ?>
                </div>
            </li>

            <li>
                <div class="sasws-price-amount"></div>
            </li>
        </ul>
    </div>
</div>