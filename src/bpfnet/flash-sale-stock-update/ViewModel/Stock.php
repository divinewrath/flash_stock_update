<?php
declare(strict_types=1);

namespace Bpfnet\FlashSaleStockUpdate\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\Registry;
use Magento\Store\Model\StoreManagerInterface;

class Stock implements ArgumentInterface
{
    public function __construct(
        readonly private Registry $registry,
        readonly private StoreManagerInterface $storeManager
    ) {
    }

    public function getProductId()
    {
        $product = $this->registry->registry('product');

        return $product ? $product->getId() : null;
    }

    public function getStoreId(): int
    {
        return (int)$this->storeManager->getStore()->getId();
    }
}
