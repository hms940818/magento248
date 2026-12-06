<?php
declare(strict_types=1);

namespace Custom\ForceMailSuccess\Plugin\Mail;

use Magento\Framework\Mail\TransportInterface;
use Psr\Log\LoggerInterface;

class TransportForceSuccessPlugin
{
    private LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function aroundSendMessage(TransportInterface $subject, callable $proceed): void
    {
        try {
            $proceed();
        } catch (\Throwable $exception) {
            $this->logger->warning(
                'Email send failed but was forced to success by Custom_ForceMailSuccess.',
                ['exception' => $exception]
            );
        }
    }
}
