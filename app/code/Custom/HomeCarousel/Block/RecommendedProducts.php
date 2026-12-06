<?php
declare(strict_types=1);

namespace Custom\HomeCarousel\Block;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Template;

class RecommendedProducts extends Template
{
    private CollectionFactory $productCollectionFactory;

    private ImageHelper $imageHelper;

    private PriceCurrencyInterface $priceCurrency;

    private ?array $cachedProducts = null;

    public function __construct(
        Template\Context $context,
        CollectionFactory $productCollectionFactory,
        ImageHelper $imageHelper,
        PriceCurrencyInterface $priceCurrency,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->productCollectionFactory = $productCollectionFactory;
        $this->imageHelper = $imageHelper;
        $this->priceCurrency = $priceCurrency;
    }

    /**
     * @return Product[]
     */
    public function getRecommendedProducts(): array
    {
        if ($this->cachedProducts !== null) {
            return $this->cachedProducts;
        }

        $limit = $this->getDisplayLimit();
        $preferredSkus = $this->getPreferredSkus();
        $products = [];

        if ($preferredSkus) {
            $preferredCollection = $this->createBaseCollection();
            $preferredCollection->addAttributeToFilter('sku', ['in' => $preferredSkus]);
            $preferredCollection->setPageSize($limit);
            $preferredCollection->setCurPage(1);
            foreach ($preferredCollection->getItems() as $item) {
                $products[(int)$item->getId()] = $item;
            }
        }

        if (count($products) < $limit) {
            $fallback = $this->createBaseCollection();
            if ($products) {
                $fallback->addAttributeToFilter('entity_id', ['nin' => array_keys($products)]);
            }
            $fallback->setPageSize($limit - count($products));
            $fallback->setCurPage(1);
            foreach ($fallback->getItems() as $item) {
                $products[(int)$item->getId()] = $item;
            }
        }

        $this->cachedProducts = array_slice(array_values($products), 0, $limit);
        return $this->cachedProducts;
    }

    public function getProductImageUrl(Product $product): string
    {
        return $this->imageHelper->init($product, 'product_small_image')->getUrl();
    }

    public function getFormattedPrice(Product $product): string
    {
        return $this->priceCurrency->convertAndFormat((float)$product->getFinalPrice());
    }

    private function createBaseCollection(): Collection
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect(['name', 'small_image', 'price', 'special_price', 'url_key', 'sku']);
        $collection->addAttributeToFilter('status', Status::STATUS_ENABLED);
        $collection->addAttributeToFilter(
            'visibility',
            ['in' => [Visibility::VISIBILITY_IN_CATALOG, Visibility::VISIBILITY_BOTH]]
        );
        $collection->addStoreFilter();
        $collection->setOrder('entity_id', 'DESC');

        return $collection;
    }

    private function getDisplayLimit(): int
    {
        $limit = (int)$this->getData('limit');
        if ($limit < 1) {
            return 10;
        }

        return min($limit, 10);
    }

    /**
     * @return string[]
     */
    private function getPreferredSkus(): array
    {
        $raw = $this->getData('preferred_skus');
        if (!is_array($raw)) {
            return [];
        }

        return array_values(array_filter(array_map('strval', $raw)));
    }
}
