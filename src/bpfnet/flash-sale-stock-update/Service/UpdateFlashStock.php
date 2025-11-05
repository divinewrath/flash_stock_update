<?php
declare(strict_types=1);

namespace Bpfnet\FlashSaleStockUpdate\Service;

use Bpfnet\FlashSaleStockUpdate\Helper\RedisPubSub;
use Bpfnet\FlashSaleStockUpdate\Model\Config;
use Exception;

readonly class UpdateFlashStock
{
    public function __construct(
        private RedisPubSub $redis
    ) {
    }

    public function execute(int $stock, int $productId, int $storeId): void
    {
        try {
            $client = $this->redis->getClient();
            $redisKey = sprintf('%s_%d_%d', Config::REDIS_PREFIX, $productId, $storeId);
            $client->set($redisKey, $stock);
            $channel = sprintf('%s_%d_%d', Config::REDIS_CHANNEL, $productId, $storeId);
            $client->publish($channel, json_encode([
                'productId' => $productId,
                'storeId' => $storeId,
                'stock' => $stock,
            ]));
        } catch (Exception $e) {
            // TODO: error handling
        }
    }
}
