<?php
declare(strict_types=1);

namespace Bpfnet\FlashSaleStockUpdate\Command;

use Bpfnet\FlashSaleStockUpdate\Helper\RedisPubSub;
use Bpfnet\FlashSaleStockUpdate\Model\Config;
use Exception;
use Magento\Framework\Console\Cli;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class UpdateStock extends Command
{
    const string PRODUCT_ID_ARGUMENT = 'product_id';
    const string STORE_ID_ARGUMENT = 'store_id';
    const string STOCK_ARGUMENT = 'stock';
    private RedisPubSub $redisPubSub;

    public function __construct(
        RedisPubSub $redisPubSub,
        ?string $name = null
    ) {
        $this->redisPubSub = $redisPubSub;
        parent::__construct($name);
    }

    protected function configure(): void
    {
        $this->setName('bpfnet:stock-update:test')
            ->setDescription('Test product stock updates ')
            ->addArgument(
                self::PRODUCT_ID_ARGUMENT,
                InputArgument::REQUIRED,
                'Product ID'
            )
            ->addArgument(
                self::STORE_ID_ARGUMENT,
                InputArgument::REQUIRED,
                'Store ID'
            )
            ->addArgument(
                self::STOCK_ARGUMENT,
                InputArgument::REQUIRED,
                'Stock Quantity'
            );
        parent::configure();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $productId = (int)$input->getArgument(self::PRODUCT_ID_ARGUMENT);
        $storeId = (int)$input->getArgument(self::STORE_ID_ARGUMENT);
        $stock = (int)$input->getArgument(self::STOCK_ARGUMENT);

        try {
            $channel = sprintf('%s_%d_%d', Config::REDIS_CHANNEL, $productId, $storeId);
            $message = json_encode(['product_id' => $productId, 'stock' => $stock, 'store_id' => $storeId]);
            $client = $this->redisPubSub->getClient();
            $client->publish($channel, $message);
            $output->writeln('Published to Redis channel ' . $channel . ': ' . $message);

        } catch (Exception $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Cli::RETURN_FAILURE;
        }

        return Cli::RETURN_SUCCESS;
    }
}
