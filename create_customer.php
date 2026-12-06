<?php
use Magento\Framework\App\Bootstrap;
use Magento\Customer\Model\CustomerFactory;
use Magento\Customer\Model\ResourceModel\Customer;

require __DIR__ . '/app/bootstrap.php';
$bootstrap = Bootstrap::create(BP, $_SERVER);
$objManager = $bootstrap->getObjectManager();

// 配置用户信息
$customerData = [
    'email' => 'test@example.com',
    'firstname' => 'Test',
    'lastname' => 'User',
    'password' => 'Test@123456',
    'website_id' => 1,
    'store_id' => 1,
    'group_id' => 1, // 1 = Default General 普通客户分组
    'is_active' => 1
];

/** @var CustomerFactory $customerFactory */
$customerFactory = $objManager->get(CustomerFactory::class);
$customer = $customerFactory->create();
$customer->setData($customerData);

try {
    /** @var Customer $customerResource */
    $customerResource = $objManager->get(Customer::class);
    $customerResource->save($customer);
    echo "✅ 前台客户创建成功：{$customerData['email']}\n";
} catch (\Exception $e) {
    echo "❌ 创建失败：" . $e->getMessage() . "\n";
}
