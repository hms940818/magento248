<?php
namespace Custom\VeritransCc\Controller\Payment;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\Result\Redirect as ResultRedirect;
use Magento\Framework\View\Result\PageFactory;

class Redirect extends Action
{
    private CheckoutSession $checkoutSession;
    private PageFactory $resultPageFactory;

    public function __construct(
        Context $context,
        CheckoutSession $checkoutSession,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute(): ResultInterface
    {
        $incrementId = (string)$this->checkoutSession->getLastRealOrderId();
        if (!$incrementId) {
            /** @var ResultRedirect $resultRedirect */
            $resultRedirect = $this->resultRedirectFactory->create();
            return $resultRedirect->setPath('checkout/cart');
        }

        return $this->resultPageFactory->create();
    }
}
