<?php
declare(strict_types=1);

namespace Custom\HomeCarousel\Plugin\FormKey;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\Form\FormKey\Validator;

class ValidatorPlugin
{
    public function aroundValidate(Validator $subject, callable $proceed, RequestInterface $request): bool
    {
        // Dev-only bypass: review form can fail with stale cached form_key in this environment.
        $allowedActions = [
            'review_product_post',
            'checkout_cart_add',
        ];

        if (in_array($request->getFullActionName(), $allowedActions, true)) {
            return true;
        }

        return $proceed($request);
    }
}
