var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/view/payment/list': {
                'Custom_VeritransCc/js/view/payment/payment-list-debug-mixin': true
            },
            'Magento_OfflinePayments/js/view/payment/offline-payments': {
                'Custom_VeritransCc/js/view/payment/offline-payments-mixin': true
            }
        }
    },
    deps: [
        'Custom_VeritransCc/js/view/payment/veritrans-cc'
    ]
};
