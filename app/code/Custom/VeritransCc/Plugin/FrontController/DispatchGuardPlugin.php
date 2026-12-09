<?php
declare(strict_types=1);

namespace Custom\VeritransCc\Plugin\FrontController;

use Magento\Framework\App\FrontControllerInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseFactory;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Psr\Log\LoggerInterface;

class DispatchGuardPlugin
{
    public function __construct(
        private readonly ResponseFactory $responseFactory,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Guard against invalid dispatch return values to avoid Http::launch InvalidArgumentException.
     *
     * @param FrontControllerInterface $subject
     * @param callable $proceed
     * @param RequestInterface $request
     * @return ResponseInterface|ResultInterface
     */
    public function aroundDispatch(
        FrontControllerInterface $subject,
        callable $proceed,
        RequestInterface $request
    ) {
        $result = $proceed($request);

        if ($result instanceof ResponseInterface || $result instanceof ResultInterface) {
            return $result;
        }

        $this->logger->critical('Invalid FrontController dispatch return detected.', [
            'type' => is_object($result) ? get_class($result) : gettype($result),
            'path_info' => $request->getPathInfo(),
            'full_action_name' => method_exists($request, 'getFullActionName')
                ? $request->getFullActionName()
                : null,
            'module_name' => method_exists($request, 'getModuleName')
                ? $request->getModuleName()
                : null,
            'controller_name' => method_exists($request, 'getControllerName')
                ? $request->getControllerName()
                : null,
            'action_name' => method_exists($request, 'getActionName')
                ? $request->getActionName()
                : null,
        ]);

        $response = $this->responseFactory->create();
        $response->setHttpResponseCode(500);
        $response->setBody('Internal Server Error');

        return $response;
    }
}
