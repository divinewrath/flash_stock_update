<?php
declare(strict_types=1);

namespace Bpfnet\FlashSaleStockUpdate\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    public const string REDIS_PREFIX = 'bpfnet_product_stock_';
    public const string REDIS_CHANNEL = 'bpfnet_product_stock_update';
    public const string XML_PATH_ENABLED = 'flash_sale_stock_update/general/enabled';

    public function __construct(
        private ScopeConfigInterface $scopeConfig
    ) {
    }

    public function isEnabled($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
