<?php
declare(strict_types=1);

namespace Bpfnet\FlashSaleStockUpdate\Helper;

use Magento\Framework\App\DeploymentConfig;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\RuntimeException;
use Predis\Client;

class RedisPubSub
{
    private Client|null $redisClient = null;

    public function __construct(
        readonly private DeploymentConfig $deploymentConfig,
    ) {
    }

    /**
     * @throws FileSystemException
     * @throws RuntimeException
     */
    public function getClient(): Client
    {
        if ($this->redisClient) {
            return $this->redisClient;
        }

        $cacheConfig = $this->deploymentConfig->get('redis_pub_sub');
        $this->redisClient = new Client([
            'scheme' => 'tcp',
            'host'   => $cacheConfig['server'] ?? '127.0.0.1',
            'port'   => $cacheConfig['port'] ?? 6379,
            'read_write_timeout' => 0,
            'timeout' => 30,
            'persistent' => true,
            'database' => $cacheConfig['database'] ?? 3,
            'password' => $cacheConfig['password'] ?? null,
        ]);

        return $this->redisClient;
    }
}
