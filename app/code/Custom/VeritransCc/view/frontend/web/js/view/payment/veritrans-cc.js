define([
    'uiComponent',
    'Magento_Checkout/js/model/payment/renderer-list'
], function (Component, rendererList) {
    'use strict';

    if (!rendererList().some(function (renderer) {
        return renderer.type === 'veritrans_cc';
    })) {
        rendererList.push({
            type: 'veritrans_cc',
            component: 'Custom_VeritransCc/js/view/payment/method-renderer/veritrans-cc-method'
        });
    }

    return Component.extend({});
});
