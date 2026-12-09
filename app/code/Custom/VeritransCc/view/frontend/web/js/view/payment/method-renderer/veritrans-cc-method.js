define([
    'Magento_Checkout/js/view/payment/default',
    'ko',
    'mage/url'
], function (Component, ko, urlBuilder) {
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

        afterPlaceOrder: function () {
            window.location.replace(urlBuilder.build('veritranscc/payment/redirect'));
        }
    });
});
