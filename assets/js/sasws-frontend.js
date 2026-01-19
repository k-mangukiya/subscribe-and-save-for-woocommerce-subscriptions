'use strict';

jQuery(function ($) {
    /**
     * Define the SASWS_Frontend class to handle subscription form interactions
     */
    class SASWS_Frontend {
        constructor() {
            this.init();
        }

        /**
         * Initialize event bindings and default subscription settings
         */
        init() {
            this.bindEvents();
            this.defaultSubscription();
        }

        /**
         * Bind event listeners to form elements
         */
        bindEvents() {
            $(document.body).on('change', '.sasws-subscribe-radio', this.handleRadio.bind(this));
            $(document.body).on('change', '.sasws-plan-select', this.handlePlanSelect.bind(this));
            $(document.body).on('change', '.sasws-period-select', this.handlePeriod.bind(this));
            $(document.body).on('change', '.sasws-interval-select', this.handleMinInterval.bind(this));
            $(document.body).on('change', '.sasws-expire-select', this.handleExpireChange.bind(this));
            $('form.cart').on('submit', this.addPriceBeforeSubmit.bind(this));
        }

        /**
         * Handle radio button change events to show/hide subscription options
         */
        handleRadio(e) {
            const radio = $(e.currentTarget),
                target = radio.data('target'),
                data = radio.closest('.sasws-billing-options'),
                addToCartButton = $('form.cart button[type="submit"]'); // Assuming the Add to Cart button is a submit button in the cart form

            if (!target) {
                return;
            }

            // Show/hide subscription options container
            if (radio.val() === 'subscribe') {
                $(target).show();
                addToCartButton.text('Sign Up Now'); // Change button text to "Sign Up Now"
            } else {
                $(target).hide();
                // Hide both starting and renewal dates when purchase option is selected
                $('.cart-date-row').hide();
                addToCartButton.text('Add to Cart'); // Revert button text to "Add to Cart"
            }

            data.find('.sasws-plan-discount').hide().css('display', 'none');
            data.find('.sasws-price-amount').hide().css('display', 'none');
            data.find('.sasws-signup-fee').hide().css('display', 'none');

            $('.cart_totals').addClass('processing').block({
                message: null,
                overlayCSS: {}
            });

            $.ajax({
                url: sasws_ajax_obj.ajax_url,
                type: 'POST',
                data: {
                    action: 'sasws_update_cart_fees',
                    nonce: sasws_ajax_obj.nonce,
                    plan_id: '',
                    signup_fee: 0,
                    discount: 0,
                    trial_duration: 0,
                    trial_period: '',
                    sasws_selected_period: '',
                    sasws_selected_interval: '',
                    sasws_selected_expiration: ''
                },
                success: (response) => {
                    if (response.success) {
                        if (typeof wc_cart_params !== 'undefined') {
                            $(document.body).trigger('wc_update_cart');
                        } else if (typeof wc_checkout_params !== 'undefined') {
                            $(document.body).trigger('update_checkout');
                        }
                    }
                },
                complete: () => {
                    $('.cart_totals').removeClass('processing').unblock();
                }
            });
        }

        /**
         * Set default subscription options based on session data
         */
        defaultSubscription() {
            const selectedRadio = $('.sasws-subscribe-radio:checked'),
                planSelect = $('.sasws-plan-select'),
                billingOptions = $('.sasws-billing-options');

            if (sasws_ajax_obj.selected_plan_id) {
                planSelect.val(sasws_ajax_obj.selected_plan_id).trigger('change');

                // Restore period, interval, and expiration
                if (sasws_ajax_obj.selected_period) {
                    billingOptions.find('.sasws-period-select').val(sasws_ajax_obj.selected_period).trigger('change');
                }
                if (sasws_ajax_obj.selected_interval) {
                    billingOptions.find('.sasws-interval-select').val(sasws_ajax_obj.selected_interval).trigger('change');
                }
                if (sasws_ajax_obj.selected_expiration) {
                    billingOptions.find('.sasws-expire-select').val(sasws_ajax_obj.selected_expiration).trigger('change');
                }

                const subscribeRadio = billingOptions.closest('.sasws-subscription-options').find('input.sasws-subscribe-radio[value="subscribe"]');
                    subscribeRadio.prop('checked', true).trigger('change');
            } else if (selectedRadio.length) {
                selectedRadio.trigger('change');
            } else if (planSelect.length && planSelect.val()) {
                planSelect.trigger('change');
            } else {
                billingOptions.find('.sasws-plan-discount').hide().css('display', 'none');
                billingOptions.find('.sasws-price-amount').hide().css('display', 'none');
                billingOptions.find('.sasws-signup-fee').hide().css('display', 'none');
            }
        }

        /**
         * Handle plan selection changes
         */
        handlePlanSelect(e) {
            const select = $(e.currentTarget),
                  option = select.find('option:selected'),
                  planType = option.data('plan-type'),
                  discountLabel = option.data('label-text') || '',
                  signupFee = parseFloat(option.data('signup-fee')) || 0,
                  trialDuration = parseFloat(option.data('trial-duration')) || 0,
                  trialPeriod = option.data('trial-period') || '',
                  currency = select.data('currency') || '',
                  data = select.closest('.sasws-billing-options'),
                  priceText = option.data('price-text') || '',
                  intervalFreq = option.data('interval-freq') || '',
                  intervalUnit = option.data('interval-unit') || '',
                  expireOptionRaw = option.data('expire-option') || '',
                  periods = option.data('periods') || {},
                  planId = option.val(),
                  discount = parseFloat(option.data('discount')) || 0;

            // Show/hide discount and signup fee fields
            if (planId && discount > 0 ) {
                data.find('.sasws-plan-discount').show().css('display', 'block');
            } else {
                data.find('.sasws-plan-discount').hide().css('display', 'none');
            }
            if (planId && signupFee > 0 ) {
                data.find('.sasws-signup-fee').show().css('display', 'inline');
                data.find('.sasws-price-amount').show().css('display', 'block');
            } else {
                data.find('.sasws-signup-fee').hide().css('display', 'none');
                data.find('.sasws-price-amount').show().css('display', 'block');
            }

            $('.cart_totals').addClass('processing').block({
                message: null,
                overlayCSS: {}
            });

            const ajaxData = {
                action: 'sasws_update_cart_fees',
                nonce: sasws_ajax_obj.nonce,
                plan_id: planId,
                signup_fee: signupFee,
                discount: discount,
                trial_duration: trialDuration,
                trial_period: trialPeriod,
                sasws_selected_period: planType === 'customer-defined' ? data.find('.sasws-period-select').val() || '' : '',
                sasws_selected_interval: planType === 'customer-defined' ? data.find('.sasws-interval-select:visible').val() || '' : '',
                sasws_selected_expiration: planType === 'customer-defined' ? data.find('.sasws-expire-select:visible').val() || '' : ''
            };

            $.ajax({
                url: sasws_ajax_obj.ajax_url,
                type: 'POST',
                data: ajaxData,
                success: (response) => {
                    if (response.success) {
                        if (typeof wc_cart_params !== 'undefined') {
                            $(document.body).trigger('wc_update_cart');
                        } else if (typeof wc_checkout_params !== 'undefined') {
                            $(document.body).trigger('update_checkout');
                        }

                        if ($('body').hasClass('single-product') && response.data.first_renewal) {
                            $('.cart-date-row').remove(); 
                            const renewal = `<div class="cart-date-row"><small><strong>First Renewal:</strong> ${response.data.first_renewal}</small></div>`;
                            $('.sasws-billing-options').after(renewal); 
                            $('.cart-date-row').show();
                        }
                    }
                },
                complete: () => {
                    $('.cart_totals').removeClass('processing').unblock();
                }
            });

            const periodSelect = data.find('.sasws-period-select');
            periodSelect.empty();

            if (Object.keys(periods).length === 0) {
                periodSelect.append(`<option value="" disabled>${sasws_ajax_obj.no_periods || 'No Periods available'}</option>`);
            } else {
                let firstPeriod = true;
                for (const [key, label] of Object.entries(periods)) {
                    const isSelected = (key === sasws_ajax_obj.selected_period && planId === sasws_ajax_obj.selected_plan_id) ? 'selected' : (firstPeriod ? 'selected' : '');
                    periodSelect.append(`<option value="${key}" ${isSelected}>${label}</option>`);
                    firstPeriod = false;
                }
            }

            // Update price display
            let displayText = trialDuration > 0 && trialPeriod ? '' : priceText;
            let freeTrialText = trialDuration > 0 && trialPeriod ? `${trialDuration} ${trialPeriod}${trialDuration > 1 ? 's' : ''} free trial, then<br>` : '';
            if (signupFee > 0 && !data.data('is-in-cart') ) {
                displayText += ` + <span class="sasws-signup-fee">${currency}${signupFee} signup fee</span><br>`;
            }

            let expireOption = '';
            if (planType !== 'customer-defined' && expireOptionRaw && expireOptionRaw !== 'cancel') {
                expireOption = /[a-zA-Z]/.test(expireOptionRaw) ? expireOptionRaw : `${expireOptionRaw} ${intervalUnit}s`;
            }

            let pricePeriodText = (intervalFreq === 'every') ? `/ ${intervalUnit}` : `${intervalFreq} ${intervalUnit}`;
            if (expireOption) {
                pricePeriodText += ` for ${expireOption}`;
            }

            data.find('.sasws-price-amount').html(`${freeTrialText}${displayText} <span class="sasws-price-period">${pricePeriodText}</span>`);
            data.find('.sasws-plan-discount').text(discountLabel);

            const isCustomerDefined = planType === 'customer-defined';
            const toggleSelectors = [
                '.sasws-billing-interval-label', '.sasws-interval-select',
                '.sasws-billing-period-label', '.sasws-period-select',
                '.sasws-billing-expiration-label', '.sasws-expire-select'
            ];
            toggleSelectors.forEach(sel => data.find(sel).toggle(isCustomerDefined));

            if (isCustomerDefined) {
                periodSelect.trigger('change');
            } else {
                data.find('.sasws-interval-select').hide();
                data.find('.sasws-expire-select').hide();
            }

            const subscribeRadio = data.find(`input[name="sasws_${select.closest('.sasws-subscription-options').data('option-type')}_option"][value="subscribe"]`);
            subscribeRadio.prop('disabled', Object.keys(periods).length === 0);
        }

        /**
         * Handle billing period selection changes
         */
        handlePeriod(e) {
            const select = $(e.currentTarget),
                data = select.closest('.sasws-billing-options'),
                selectedPeriod = select.val(),
                intervalSelects = data.find('.sasws-interval-select'),
                expireSelects = data.find('.sasws-expire-select');

            if (!selectedPeriod) {
                intervalSelects.hide();
                expireSelects.hide();
                const selectedOption = data.find('.sasws-plan-select option:selected');
                const priceText = selectedOption.data('price-text') || '';
                const signupFee = parseFloat(selectedOption.data('signup-fee')) || 0;
                const trialDuration = parseFloat(selectedOption.data('trial-duration')) || 0;
                const trialPeriod = selectedOption.data('trial-period') || '';
                const currency = select.data('currency') || data.find('.sasws-plan-select').data('currency') || '';
                let displayText = trialDuration > 0 && trialPeriod ? '' : priceText;
                let freeTrialText = trialDuration > 0 && trialPeriod ? `${trialDuration} ${trialPeriod}${trialDuration > 1 ? 's' : ''} free trial, then<br>` : '';
                if (!freeTrialText && signupFee > 0 && !(trialDuration > 0 && trialPeriod)) {
                    displayText += ` + ${currency}${signupFee} signup fee`;
                }
                data.find('.sasws-price-amount').html(`${freeTrialText}${displayText}`);
                $('.cart-date-row').hide(); // Hide dates if no period is selected
                return;
            }

            intervalSelects.hide();
            expireSelects.hide();
            data.find(`.sasws-interval-select[data-interval-for="${selectedPeriod}"]`).show();
            data.find(`.sasws-expire-select[data-expire-for="${selectedPeriod}"]`).show();

            // Trigger AJAX to update renewal date
            $('.cart_totals').addClass('processing').block({
                message: null,
                overlayCSS: {}
            });

            const selectedOption = data.find('.sasws-plan-select option:selected');
            const ajaxData = {
                action: 'sasws_update_cart_fees',
                nonce: sasws_ajax_obj.nonce,
                plan_id: selectedOption.val() || '',
                signup_fee: parseFloat(selectedOption.data('signup-fee')) || 0,
                discount: parseFloat(selectedOption.data('discount')) || 0,
                trial_duration: parseFloat(selectedOption.data('trial-duration')) || 0,
                trial_period: selectedOption.data('trial-period') || '',
                sasws_selected_period: selectedPeriod,
                sasws_selected_interval: data.find('.sasws-interval-select:visible').val() || '',
                sasws_selected_expiration: data.find('.sasws-expire-select:visible').val() || ''
            };

            $.ajax({
                url: sasws_ajax_obj.ajax_url,
                type: 'POST',
                data: ajaxData,
                success: (response) => {
                    if (response.success) {
                        if (typeof wc_cart_params !== 'undefined') {
                            $(document.body).trigger('wc_update_cart');
                        } else if (typeof wc_checkout_params !== 'undefined') {
                            $(document.body).trigger('update_checkout');
                        }
                        if ($('body').hasClass('single-product') && response.data.first_renewal) {
                            $('.cart-date-row').remove();
                            const renewal = `<div class="cart-date-row"><small><strong>First Renewal:</strong> ${response.data.first_renewal}</small></div>`;
                            $('.sasws-billing-options').after(renewal);
                            $('.cart-date-row').show();
                        }
                    }
                },
                complete: () => {
                    $('.cart_totals').removeClass('processing').unblock();
                }
            });

            data.find(`.sasws-expire-select[data-expire-for="${selectedPeriod}"]`).trigger('change');
        }

        /**
         * Handle minimum interval selection changes
         */
        handleMinInterval(e) {
            const select = $(e.currentTarget),
                  intervalVal = select.val(),
                  data = select.closest('.sasws-billing-options'),
                  selectedPeriod = data.find('.sasws-period-select').val(),
                  expire = data.find(`.sasws-expire-select[data-expire-for="${selectedPeriod}"]`);

            expire.empty();
            expire.append(`<option value="never" ${sasws_ajax_obj.selected_expiration === 'never' ? 'selected' : ''}>${sasws_ajax_obj.never_expire || 'Never expire'}</option>`);

            const match = intervalVal.match(/(\d+)/),
                  step = match ? parseInt(match[1], 10) : 1,
                  periodMax = { day: 90, week: 52, month: 24, year: 5 },
                  max = periodMax[selectedPeriod] || 90;

            for (let i = step; i <= max; i += step) {
                const value = `${i} ${selectedPeriod}`;
                const isSelected = (value === sasws_ajax_obj.selected_expiration) ? 'selected' : '';
                expire.append(`<option value="${value}" ${isSelected}>${i} ${selectedPeriod}</option>`);
            }

            // Trigger AJAX to update renewal date
            $('.cart_totals').addClass('processing').block({
                message: null,
                overlayCSS: {}
            });

            const selectedOption = data.find('.sasws-plan-select option:selected');
            const ajaxData = {
                action: 'sasws_update_cart_fees',
                nonce: sasws_ajax_obj.nonce,
                plan_id: selectedOption.val() || '',
                signup_fee: parseFloat(selectedOption.data('signup-fee')) || 0,
                discount: parseFloat(selectedOption.data('discount')) || 0,
                trial_duration: parseFloat(selectedOption.data('trial-duration')) || 0,
                trial_period: selectedOption.data('trial-period') || '',
                sasws_selected_period: selectedPeriod,
                sasws_selected_interval: intervalVal,
                sasws_selected_expiration: expire.val() || ''
            };

            $.ajax({
                url: sasws_ajax_obj.ajax_url,
                type: 'POST',
                data: ajaxData,
                success: (response) => {
                    if (response.success) {
                        if (typeof wc_cart_params !== 'undefined') {
                            $(document.body).trigger('wc_update_cart');
                        } else if (typeof wc_checkout_params !== 'undefined') {
                            $(document.body).trigger('update_checkout');
                        }
                        if ($('body').hasClass('single-product') && response.data.first_renewal) {
                            $('.cart-date-row').remove();
                            const renewal = `<div class="cart-date-row"><small><strong>First Renewal:</strong> ${response.data.first_renewal}</small></div>`;
                            $('.sasws-billing-options').after(renewal);
                            $('.cart-date-row').show();
                        }
                    }
                },
                complete: () => {
                    $('.cart_totals').removeClass('processing').unblock();
                }
            });

            expire.trigger('change');
        }

        /**
         * Handle expiration selection changes
         */
        handleExpireChange(e) {
            const select = $(e.currentTarget),
                  data = select.closest('.sasws-billing-options'),
                  planSelect = data.find('.sasws-plan-select'),
                  selectedOption = planSelect.find('option:selected'),
                  basePrice = selectedOption.data('price-text') || '',
                  signupFee = parseFloat(selectedOption.data('signup-fee')) || 0,
                  trialDuration = parseFloat(selectedOption.data('trial-duration')) || 0,
                  trialPeriod = selectedOption.data('trial-period') || '',
                  currency = select.data('currency') || data.find('.sasws-plan-select').data('currency') || '',
                  intervalVal = data.find('.sasws-interval-select:visible').val() || '',
                  selectedPeriod = data.find('.sasws-period-select').val() || '',
                  expireVal = select.val() || '';

            let displayPrice = trialDuration > 0 && trialPeriod ? '' : basePrice;
            let freeTrialText = trialDuration > 0 && trialPeriod ? `${trialDuration} ${trialPeriod}${trialDuration > 1 ? 's' : ''} free trial, then<br>` : '';
            if (signupFee > 0 ) {
                displayPrice += ` + <span class="sasws-signup-fee">${currency}${signupFee} signup fee</span><br>`;
            }

            const intervalNumMatch = intervalVal.match(/\d+/),
                  intervalNum = intervalNumMatch ? parseInt(intervalNumMatch[0], 10) : 1,
                  intervalPeriod = selectedPeriod + (intervalNum > 1 ? 's' : '');

            let intervalText = '';
            if (intervalVal === 'every' || !intervalVal) {
                intervalText = `/ ${selectedPeriod}`;
            } else {
                intervalText = `${intervalVal} ${intervalPeriod}`;
            }

            let expireText = '';
            if (expireVal && expireVal !== 'never' && expireVal !== 'never-expire') {
                const expireNumMatch = expireVal.match(/\d+/),
                      expireNum = expireNumMatch ? parseInt(expireNumMatch[0], 10) : 1,
                      expirePeriod = selectedPeriod + (expireNum > 1 ? 's' : '');
                const displayExpireVal = `${expireNum} ${expirePeriod}`;
                expireText = ` for ${displayExpireVal}`;
            }

            const finalPriceText = `${freeTrialText}${displayPrice} <span class="sasws-price-period">${intervalText}${expireText}</span>`;
            data.find('.sasws-price-amount').html(finalPriceText);
        }

        /**
         * Add hidden inputs to form before submission
         */
        addPriceBeforeSubmit(e) {
            const selectedOption = $('.sasws-plan-select option:selected');
            if (!selectedOption.length) return;

            const priceText = selectedOption.data('price-text') || '',
                priceValue = parseFloat(priceText.replace(/[^\d.]/g, '')) || 0,
                signupFee = parseFloat(selectedOption.data('signup-fee')) || 0,
                trialDuration = parseFloat(selectedOption.data('trial-duration')) || 0,
                trialPeriod = selectedOption.data('trial-period') || '',
                planId = selectedOption.val() || '',
                discount = parseFloat(selectedOption.data('discount')) || 0, // Add discount
                data = selectedOption.closest('.sasws-billing-options'),
                selectedPeriod = data.find('.sasws-period-select').val() || '',
                intervalVal = data.find('.sasws-interval-select:visible').val() || '',
                expireVal = data.find('.sasws-expire-select:visible').val() || '';

            $('input[name="sasws_selected_price"]').remove();
            $('input[name="sasws_signup_fee"]').remove();
            $('input[name="sasws_selected_plan_id"]').remove();
            $('input[name="sasws_selected_period"]').remove();
            $('input[name="sasws_selected_interval"]').remove();
            $('input[name="sasws_selected_expiration"]').remove();
            $('input[name="sasws_trial_duration"]').remove();
            $('input[name="sasws_trial_period"]').remove();
            $('input[name="sasws_discount"]').remove(); // Remove previous discount input
            $('input[name="sasws_nonce"]').remove();

            const finalPrice = (trialDuration > 0 && trialPeriod) ? signupFee : priceValue;
            const finalSignupFee = (trialDuration > 0 && trialPeriod) ? 0 : signupFee;

            // Add hidden inputs to the form
            $('<input>', { type: 'hidden', name: 'sasws_selected_price', value: finalPrice }).appendTo('form.cart');
            $('<input>', { type: 'hidden', name: 'sasws_signup_fee', value: finalSignupFee }).appendTo('form.cart');
            $('<input>', { type: 'hidden', name: 'sasws_selected_plan_id', value: planId }).appendTo('form.cart');
            $('<input>', { type: 'hidden', name: 'sasws_discount', value: discount }).appendTo('form.cart'); // Add discount
            $('<input>', { type: 'hidden', name: 'sasws_nonce', value: sasws_ajax_obj.nonce }).appendTo('form.cart');
            if (trialDuration > 0) {
                $('<input>', { type: 'hidden', name: 'sasws_trial_duration', value: trialDuration }).appendTo('form.cart');
                $('<input>', { type: 'hidden', name: 'sasws_trial_period', value: trialPeriod }).appendTo('form.cart');
            }
            if (selectedPeriod) {
                $('<input>', { type: 'hidden', name: 'sasws_selected_period', value: selectedPeriod }).appendTo('form.cart');
                $('<input>', { type: 'hidden', name: 'sasws_selected_interval', value: intervalVal }).appendTo('form.cart');
                $('<input>', { type: 'hidden', name: 'sasws_selected_expiration', value: expireVal }).appendTo('form.cart');
            }
        }
    }

    new SASWS_Frontend();
});