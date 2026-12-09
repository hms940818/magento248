var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/view/payment/list': {
                'Custom_VeritransCc/js/view/payment/list-mixin': true
            }
        }
    },
    deps: [
        'Custom_VeritransCc/js/view/payment/veritrans-cc'
    ]
};
