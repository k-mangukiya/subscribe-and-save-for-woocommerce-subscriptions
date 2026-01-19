'use strict';

jQuery(function ($) {

    /**
     * SASWS_Admin class
     * Handles the admin functionality for Subscribe and Save for Woo Subscriptions plugin.
     */
    class SASWS_Admin {
        constructor() {
            this.init();
        }

        /**
         * Initialize plugin admin scripts
         */
        init() {
            this.bindEvents();
            $('.sasws-select-field').each((i, el) => {
                this.toggleVisibility({ currentTarget: el });
            });
            $('.sasws-period-checkbox').each((i, checkbox) => {
                this.togglePeriod({ currentTarget: checkbox });
            });
            this.toggleProductFilter({ currentTarget: $('[name="sasws_settings[sasws_rule_type]"]') });
            this.initPlaceholder();
            this.updateExpireOption();
        }

        /**
         * Bind all DOM events
         */
        bindEvents() {
            $(document.body).on('change', '.sasws-select-field', this.toggleVisibility.bind(this));
            $(document.body).on('click', '.sasws-create-rule-btn.disabled', (e) => {
                e.preventDefault();
                this.showDisabledAlert();
            });
            $(document.body).on('click', '#sasws-alert-modal .sasws-close-btn', this.closeModal);
            $(document.body).on('click', '.sasws-tabs li', this.ruleDataClick.bind(this));
            $(document.body).on('change', '.sasws-period-checkbox', this.togglePeriod.bind(this));
            $(document.body).on('change', '[name="sasws_settings[sasws_rule_type]"]', this.toggleProductFilter.bind(this));
            $(document.body).on('change', '[name="sasws_settings[interval_period_unit]"], [name="sasws_settings[interval_freq]"]', this.updateExpireOption.bind(this));
        }

        /**
         * Update the expire options dynamically based on interval settings
         */
        updateExpireOption() {
            const periodSelect  = $('[name="sasws_settings[interval_period_unit]"]'),
                freqSelect      = $('[name="sasws_settings[interval_freq]"]'),
                expireSelect    = $('[name="sasws_settings[expire_option]"]'),
                period          = periodSelect.val() || 'day', 
                freq            = freqSelect.val() || 'every', 
                currentValue    = expireSelect.val() || 'cancel',
                freqMultiplier = freq === 'every' ? 1 : parseInt(freq.match(/\d+/)) || 1;

            expireSelect.empty();

            expireSelect.append($('<option>', {
                value: 'cancel',
                text: sasws_ajax_obj.cancelOption || 'Do not stop until cancelled'
            }));

            let validValues = [];

            for (let value = freqMultiplier; value <= 24; value += freqMultiplier) {
                const label = value === 1 ? `${value} ${period}` : `${value} ${period}s`;

                expireSelect.append($('<option>', {
                    value: value,
                    text: label
                }));

                validValues.push(value);
            }

            expireSelect.val(validValues.includes(parseInt(currentValue)) ? currentValue : 'cancel');
        }

        /**
         * Toggle visibility of product/cart fields based on rule type
         */
        toggleProductFilter(e) {
            const select = $(e.currentTarget),
                ruleType = select.val(),
                productFilterSection = $('.sasws-product-filter-section'),
                productFields = $('.sasws-product-fields'),
                subtotalSection = $('.sasws-subtotal-section');

            if (ruleType === 'cart') {
                productFilterSection.hide();
                productFields.hide();
                subtotalSection.show();
            } else {
                productFilterSection.show();
                subtotalSection.hide();
                this.toggleVisibility({ currentTarget: $('.sasws_product_filter') });
            }
        }

        /**
         * Enable/disable interval inputs based on checkbox
         */
        togglePeriod(e) {
            const checkbox = $(e.currentTarget),
                period = checkbox.data('period'),
                isChecked = checkbox.is(':checked');

            $(`.sasws-interval-inputs[data-inputs-for="${period}"] select`).prop('disabled', !isChecked);
        }

        /**
         * Handle click on rule tabs
         */
        ruleDataClick(e) {
            const click = $(e.currentTarget),
                tab = click.data('tab');

            $('.sasws-tabs li').removeClass('active');
            click.addClass('active');

            $('.sasws-tab-content').removeClass('active');
            $('#sasws-tab-' + tab).addClass('active');
        }

        /**
         * Initialize Select2 placeholders for various selects
         */
        initPlaceholder() {
            $('.sasws-select2').select2({
                width: '100%'
            });

            $('.sasws-select-products').select2({
                width: '100%',
                placeholder: sasws_ajax_obj.selectProductPlaceholder || 'Select a product...'
            });

            $('.sasws-select-categories').select2({
                width: '100%',
                placeholder: sasws_ajax_obj.selectCategoryPlaceholder || 'Select a category...'
            });

            $('.sasws-select-users').select2({
                width: '100%',
                placeholder: sasws_ajax_obj.selectUsersPlaceholder || 'Select a users...'
            });

            $('.sasws-select-user-roles').select2({
                width: '100%',
                placeholder: sasws_ajax_obj.selectUserRolesPlaceholder || 'Select a user roles...'
            });
        }

        /**
         * Toggle visibility of dependent fields
         */
        toggleVisibility(e) {
            var __this = $(e.currentTarget);

            if (__this.is('select')) {
                var target = __this.find(':selected').data('show'),
                    hideElement = __this.data('hide');
                $(document.body).find(hideElement).hide();
                $(document.body).find(target).show();
            } else {
                var target = __this.data('show');
                $(document.body).find(target).toggle();
            }
        }

        /**
         * Show alert when attempting to create rule without plans
         */
        showDisabledAlert() {
            const ruleType = window.location.href.includes('rule_type=cart') ? 'cart' : 'product';

            const message = ruleType === 'cart'
                ? 'Please create atleast one subscribe plan before creating the cart rule !'
                : 'Please create atleast one subscribe plan before creating the product rule !';

            this.openModal(message);
        }

        /**
         * Open alert modal with message
         */
        openModal(message) {
            const modal = $('#sasws-alert-modal');
            modal.find('.sasws-modal-message').text(message);
            modal.fadeIn();
        }

        /**
         * Close alert modal
         */
        closeModal() {
            $('#sasws-alert-modal').fadeOut();
        }

    }

    new SASWS_Admin();
});