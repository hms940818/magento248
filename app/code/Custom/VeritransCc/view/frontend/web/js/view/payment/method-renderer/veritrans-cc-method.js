define([
    'Magento_Checkout/js/view/payment/default',
    'ko',
    'mage/url',
    'jquery'
], function (Component, ko, urlBuilder, $) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Custom_VeritransCc/payment/veritrans-cc'
        },

        redirectAfterPlaceOrder: false,

        initObservable: function () {
            this._super().observe([
                'creditCardType',
                'creditCardNumber',
                'creditCardExpMonth',
                'creditCardExpYear',
                'creditCardVerificationNumber'
            ]);

            return this;
        },

        initialize: function () {
            var currentYear = new Date().getFullYear();
            var years = [];
            var months = [];
            var i;

            this._super();

            for (i = 1; i <= 12; i++) {
                months.push({
                    value: i < 10 ? '0' + i : '' + i,
                    label: i < 10 ? '0' + i : '' + i
                });
            }

            for (i = 0; i <= 15; i++) {
                years.push({
                    value: '' + (currentYear + i),
                    label: '' + (currentYear + i)
                });
            }

            this.ccMonths = ko.observableArray(months);
            this.ccYears = ko.observableArray(years);

            return this;
        },

        getCode: function () {
            return 'veritrans_cc';
        },

        getTitle: function () {
            return 'Veritrans 信用卡（沙盒）';
        },

        getCcTypes: function () {
            return [
                {value: 'VI', label: 'Visa'},
                {value: 'MC', label: 'MasterCard'},
                {value: 'AE', label: 'American Express'},
                {value: 'JCB', label: 'JCB'}
            ];
        },

        getData: function () {
            return {
                method: this.getCode(),
                additional_data: {
                    cc_type: this.creditCardType(),
                    cc_number: this.creditCardNumber(),
                    cc_exp_month: this.creditCardExpMonth(),
                    cc_exp_year: this.creditCardExpYear(),
                    cc_cid: this.creditCardVerificationNumber()
                }
            };
        },

        validate: function () {
            var message;

            if (!this.creditCardType()) {
                message = '请选择信用卡类型。';
            } else if (!this.creditCardNumber() || !/^\d{13,19}$/.test(this.creditCardNumber())) {
                message = '请输入 13 到 19 位信用卡号。';
            } else if (!this.creditCardExpMonth() || !this.creditCardExpYear()) {
                message = '请选择信用卡有效期。';
            } else if (!this.creditCardVerificationNumber() || !/^\d{3,4}$/.test(this.creditCardVerificationNumber())) {
                message = '请输入 3 到 4 位安全码 (CVV)。';
            }

            if (message) {
                this.messageContainer.addErrorMessage({message: message});

                if ($('.payment-method._active .payment-method-content').length) {
                    $('.payment-method._active .payment-method-content')[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                return false;
            }

            return this._super();
        },

        afterPlaceOrder: function () {
            window.location.replace(urlBuilder.build('veritranscc/payment/redirect'));
        }
    });
});
