<?php
/**
 * Veritrans sandbox configuration values used for test environments.
 *
 * Apply with:
 * php bin/magento config:set payment/veritrans_cc/test_mode 1
 * php bin/magento config:set payment/veritrans_cc/merchant_id <your-merchant-id>
 * php bin/magento config:set payment/veritrans_cc/client_key <your-client-key>
 * php bin/magento config:set payment/veritrans_cc/server_key <your-server-key>
 */
return [
    'payment/veritrans_cc/active' => 1,
    'payment/veritrans_cc/title' => 'Veritrans Credit Card (Sandbox)',
    'payment/veritrans_cc/test_mode' => 1,
    'payment/veritrans_cc/merchant_id' => 'SB-MID-TEST',
    'payment/veritrans_cc/client_key' => 'SB-CLIENT-KEY-REPLACE-ME',
    'payment/veritrans_cc/server_key' => 'SB-SERVER-KEY-REPLACE-ME',
    'payment/veritrans_cc/api_url' => 'https://api.sandbox.veritrans.co.id',
    'payment/veritrans_cc/order_status' => 'pending_payment',
    'payment/veritrans_cc/sort_order' => 320,
];
