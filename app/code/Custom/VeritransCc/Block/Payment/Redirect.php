<?php
namespace Custom\VeritransCc\Block\Payment;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\View\Element\Template;

class Redirect extends Template
{
    private CheckoutSession $checkoutSession;

    public function __construct(
        Template\Context $context,
        CheckoutSession $checkoutSession,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->checkoutSession = $checkoutSession;
    }

    public function getLastRealOrderId(): string
    {
        return (string)$this->checkoutSession->getLastRealOrderId();
    }

    public function getPayUrl(): string
    {
        return $this->getUrl('veritranscc/payment/pay');
    }
}
