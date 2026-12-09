# Veritrans Credit Card Test Setup

## 1) Enable module

```bash
php bin/magento module:enable Custom_VeritransCc
php bin/magento setup:upgrade
php bin/magento cache:flush
```

## 2) Configure sandbox credentials

Use Admin: `Stores > Configuration > Sales > Payment Methods > Veritrans Credit Card`

Or CLI:

```bash
php bin/magento config:set payment/veritrans_cc/active 1
php bin/magento config:set payment/veritrans_cc/title "Veritrans Credit Card (Sandbox)"
php bin/magento config:set payment/veritrans_cc/test_mode 1
php bin/magento config:set payment/veritrans_cc/merchant_id "SB-MID-TEST"
php bin/magento config:set payment/veritrans_cc/client_key "SB-CLIENT-KEY-REPLACE-ME"
php bin/magento config:set payment/veritrans_cc/server_key "SB-SERVER-KEY-REPLACE-ME"
php bin/magento config:set payment/veritrans_cc/api_url "https://api.sandbox.veritrans.co.id"
php bin/magento cache:flush
```

## 3) Test files created

- `dev/tests/config/veritrans-test-config.php`
- `app/etc/env.veritrans.test.php.sample`

## 4) Important note

Current implementation is prepared for sandbox checkout flow and admin configuration.
Production-mode authorization/capture API calls to Veritrans are intentionally not implemented in this initial import and should be completed before go-live.
