<?php
namespace Custom\VeritransCc\Controller\Payment;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\DB\TransactionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\OrderFactory;
use Magento\Sales\Model\Service\InvoiceService;

class Pay extends Action
{
    private CheckoutSession $checkoutSession;
    private OrderFactory $orderFactory;
    private InvoiceService $invoiceService;
    private TransactionFactory $transactionFactory;

    public function __construct(
        Context $context,
        CheckoutSession $checkoutSession,
        OrderFactory $orderFactory,
        InvoiceService $invoiceService,
        TransactionFactory $transactionFactory
    ) {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
        $this->orderFactory = $orderFactory;
        $this->invoiceService = $invoiceService;
        $this->transactionFactory = $transactionFactory;
    }

    public function execute(): ResultInterface
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        try {
            $incrementId = (string)$this->checkoutSession->getLastRealOrderId();
            if (!$incrementId) {
                throw new LocalizedException(__('Cannot find last order for payment.'));
            }

            $order = $this->orderFactory->create()->loadByIncrementId($incrementId);
            if (!$order->getId()) {
                throw new LocalizedException(__('Order is not found.'));
            }

            if ($order->getPayment()->getMethod() !== 'veritrans_cc') {
                throw new LocalizedException(__('Order payment method is not Veritrans CC.'));
            }

            if ($order->canInvoice()) {
                $invoice = $this->invoiceService->prepareInvoice($order);
                if (!$invoice || !$invoice->getTotalQty()) {
                    throw new LocalizedException(__('Cannot create invoice for this order.'));
                }

                $invoice->setRequestedCaptureCase(\Magento\Sales\Model\Order\Invoice::CAPTURE_OFFLINE);
                $invoice->register();
                $invoice->pay();

                $order->setIsInProcess(true);
                $order->setState(Order::STATE_PROCESSING);
                $order->setStatus($order->getConfig()->getStateDefaultStatus(Order::STATE_PROCESSING));
                $order->addStatusHistoryComment(__('Veritrans sandbox mock payment completed.'));

                $transaction = $this->transactionFactory->create();
                $transaction->addObject($invoice)->addObject($order);
                $transaction->save();
            }

            return $resultRedirect->setPath('checkout/onepage/success');
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $resultRedirect->setPath('checkout/cart');
        }
    }
}
