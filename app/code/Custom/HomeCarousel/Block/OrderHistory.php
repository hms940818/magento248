<?php
declare(strict_types=1);

namespace Custom\HomeCarousel\Block;

use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Template;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;

class OrderHistory extends Template
{
    private const DEFAULT_LIMIT = 20;

    private const MAX_LIMIT = 20;

    private CustomerSession $customerSession;

    private OrderCollectionFactory $orderCollectionFactory;

    private ProductRepositoryInterface $productRepository;

    private ImageHelper $imageHelper;

    private PriceCurrencyInterface $priceCurrency;

    private ?array $cachedItems = null;

    public function __construct(
        Template\Context $context,
        CustomerSession $customerSession,
        OrderCollectionFactory $orderCollectionFactory,
        ProductRepositoryInterface $productRepository,
        ImageHelper $imageHelper,
        PriceCurrencyInterface $priceCurrency,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->productRepository = $productRepository;
        $this->imageHelper = $imageHelper;
        $this->priceCurrency = $priceCurrency;
    }

    public function isCustomerLoggedIn(): bool
    {
        return $this->customerSession->isLoggedIn();
    }

    /**
     * @return array<int, array{product: Product, ordered_at: string, order_increment: string}>
     */
    public function getOrderHistoryItems(): array
    {
        if (!$this->isCustomerLoggedIn()) {
            return [];
        }

        if ($this->cachedItems !== null) {
            return $this->cachedItems;
        }

        $customerId = (int)$this->customerSession->getCustomerId();
        if ($customerId <= 0) {
            $this->cachedItems = [];
            return $this->cachedItems;
        }

        $limit = $this->getDisplayLimit();
        $orders = $this->orderCollectionFactory->create();
        $orders->addFieldToFilter('customer_id', $customerId);
        $orders->addFieldToFilter('state', ['nin' => [Order::STATE_CANCELED]]);
        $orders->setOrder('created_at', 'DESC');
        $orders->setPageSize(50);
        $orders->setCurPage(1);

        $seenProductIds = [];
        $items = [];

        foreach ($orders as $order) {
            foreach ($order->getAllVisibleItems() as $orderItem) {
                $productId = (int)$orderItem->getProductId();
                if ($productId <= 0 || isset($seenProductIds[$productId])) {
                    continue;
                }

                try {
                    $product = $this->productRepository->getById($productId, false, (int)$order->getStoreId());
                } catch (NoSuchEntityException $e) {
                    continue;
                }

                $seenProductIds[$productId] = true;
                $items[] = [
                    'product' => $product,
                    'ordered_at' => (string)$order->getCreatedAt(),
                    'order_increment' => (string)$order->getIncrementId(),
                ];

                if (count($items) >= $limit) {
                    break 2;
                }
            }
        }

        $this->cachedItems = $items;
        return $this->cachedItems;
    }

    public function getProductImageUrl(Product $product): string
    {
        return $this->imageHelper->init($product, 'product_small_image')->getUrl();
    }

    public function getFormattedPrice(Product $product): string
    {
        return $this->priceCurrency->convertAndFormat((float)$product->getFinalPrice());
    }

    public function formatOrderedDate(string $orderedAt): string
    {
        if ($orderedAt === '') {
            return '';
        }

        return (string)$this->formatDate($orderedAt, \IntlDateFormatter::MEDIUM, false);
    }

    private function getDisplayLimit(): int
    {
        $limit = (int)$this->getData('limit');
        if ($limit < 1) {
            return self::DEFAULT_LIMIT;
        }

        return min($limit, self::MAX_LIMIT);
    }
}
