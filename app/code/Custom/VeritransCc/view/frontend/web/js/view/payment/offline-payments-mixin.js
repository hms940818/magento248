define([
    'Magento_Checkout/js/model/payment/renderer-list'
], function (rendererList) {
    'use strict';

    return function (Target) {
        return Target.extend({
            initialize: function () {
                var i;
                var exists = false;

                for (i = 0; i < rendererList().length; i++) {
                    if (rendererList()[i].type === 'veritrans_cc') {
                        exists = true;
                        break;
                    }
                }

                if (!exists) {
                    rendererList.push({
                        type: 'veritrans_cc',
                        component: 'Custom_VeritransCc/js/view/payment/method-renderer/veritrans-cc-method'
                    });
                }

                return this._super();
            }
        });
    };
});
