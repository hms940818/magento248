define([
    'Magento_Checkout/js/model/payment/renderer-list'
], function (rendererList) {
    'use strict';

    function ensureVeritransRenderer() {
        var exists = rendererList().some(function (renderer) {
            return renderer.type === 'veritrans_cc';
        });

        if (!exists) {
            rendererList.push({
                type: 'veritrans_cc',
                component: 'Custom_VeritransCc/js/view/payment/method-renderer/veritrans-cc-method'
            });
            // Debug marker to confirm fallback registration happened.
            // eslint-disable-next-line no-console
            console.info('[VeritransCc] renderer fallback registered in payment-list mixin');
        }
    }

    return function (Target) {
        return Target.extend({
            initialize: function () {
                ensureVeritransRenderer();
                // eslint-disable-next-line no-console
                console.info('[VeritransCc] payment-list initialize, renderer count:', rendererList().length);

                return this._super();
            },

            createRenderer: function (paymentMethodData) {
                if (paymentMethodData && paymentMethodData.method === 'veritrans_cc') {
                    ensureVeritransRenderer();
                    // eslint-disable-next-line no-console
                    console.info('[VeritransCc] createRenderer for veritrans_cc', paymentMethodData);
                }

                return this._super(paymentMethodData);
            }
        });
    };
});
