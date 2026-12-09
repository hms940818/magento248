<?php
namespace Custom\VeritransCc\Model\Ui;

use Custom\VeritransCc\Model\Payment\VeritransCc;
use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Payment\Model\CcConfig;

class ConfigProvider implements ConfigProviderInterface
{
    private CcConfig $ccConfig;

    public function __construct(CcConfig $ccConfig)
    {
        $this->ccConfig = $ccConfig;
    }

    public function getConfig(): array
    {
        return [
            'payment' => [
                'ccform' => [
                    'availableTypes' => [
                        VeritransCc::CODE => $this->ccConfig->getCcAvailableTypes(),
                    ],
                    'months' => [
                        VeritransCc::CODE => $this->ccConfig->getCcMonths(),
                    ],
                    'years' => [
                        VeritransCc::CODE => $this->ccConfig->getCcYears(),
                    ],
                    'hasVerification' => [
                        VeritransCc::CODE => true,
                    ],
                    'hasSsCardType' => [
                        VeritransCc::CODE => false,
                    ],
                    'ssStartYears' => [
                        VeritransCc::CODE => [],
                    ],
                    'cvvImageUrl' => [
                        VeritransCc::CODE => $this->ccConfig->getCvvImageUrl(),
                    ],
                    'cvvImageAlt' => [
                        VeritransCc::CODE => (string)__('Card Verification Number Visual Reference'),
                    ],
                    'icons' => [],
                ],
            ],
        ];
    }
}
