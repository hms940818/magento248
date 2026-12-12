<?php
namespace Custom\VeritransCc\Model\Payment;

use Magento\Framework\Exception\LocalizedException;
use Magento\Payment\Model\InfoInterface;
use Magento\Payment\Model\Method\Cc;

class VeritransCc extends Cc
{
    public const CODE = 'veritrans_cc';

    protected $_code = self::CODE;
    protected $_isGateway = true;
    protected $_canAuthorize = true;
    protected $_canCapture = false;
    protected $_canRefund = false;
    protected $_canUseCheckout = true;
    protected $_canUseInternal = true;

    /**
     * Keep method visible in checkout while sandbox flow is enabled.
     */
    public function isAvailable($quote = null)
    {
        if (!(bool)$this->getConfigData('active')) {
            return false;
        }

        return true;
    }

    /**
     * In sandbox mode we mark an authorization as successful for checkout flow verification.
     * Real authorization must be implemented against Veritrans API before production usage.
     */
    public function authorize(InfoInterface $payment, $amount)
    {
        parent::authorize($payment, $amount);

        if (!(bool)$this->getConfigData('test_mode')) {
            throw new LocalizedException(
                __('Veritrans API authorize flow is not implemented for production mode yet.')
            );
        }

        $payment->setTransactionId('veritrans-test-' . time());
        $payment->setIsTransactionClosed(false);
        $payment->setAdditionalInformation('veritrans_cc_authorize_called_at', date('c'));
        $payment->setAdditionalInformation('veritrans_cc_authorize_amount', (float)$amount);

        return $this;
    }
}
