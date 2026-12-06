<?php
declare(strict_types=1);

namespace Custom\HomeCarousel\Plugin\Review;

use Magento\Framework\App\RequestInterface;
use Magento\Review\Model\Review;

class AutoApprovePlugin
{
    public function __construct(
        private readonly RequestInterface $request
    ) {
    }

    public function beforeSave(Review $subject): void
    {
        if ($this->request->getFullActionName() !== 'review_product_post') {
            return;
        }

        if ((int)$subject->getStatusId() === Review::STATUS_PENDING) {
            $subject->setStatusId(Review::STATUS_APPROVED);
        }
    }
}
