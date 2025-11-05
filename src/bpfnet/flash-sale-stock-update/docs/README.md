# Flash Stock Update Module [WIP]
[Last updated: 2025-11-05]

This Magento 2 module provides real-time product stock updates.

## Functionality

The module includes a single command, `bpfnet:stock-update:test`, which allows for manual stock adjustments for any given product. The command takes the following arguments:

- `product_id`: The ID of the product to update.
- `store_id`: The ID of the store where the product is sold.
- `stock`: The new stock quantity.

When executed, the command publishes a JSON message to a Redis channel, which is dynamically named based on the product and store IDs.
This allows other parts of the application to subscribe to these channels and receive immediate notifications of stock changes.
