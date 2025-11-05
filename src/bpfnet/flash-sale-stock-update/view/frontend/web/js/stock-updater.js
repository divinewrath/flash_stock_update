define([
    'uiComponent',
    'ko',
    'jquery'
], function (Component, ko, $) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Bpfnet_FlashSaleStockUpdate/stock-updater',
            productId: null,
            storeId: null,
            stock: ko.observable(0)
        },

        initialize: function () {
            this._super();
            this.observe(['stock']);
            this.startStockUpdates();
        },

        startStockUpdates: function () {
            var self = this;
            var channel = `bpfnet_product_stock_update_${this.productId}_${this.storeId}`;
            var eventSource = new EventSource(`http://localhost:3000/events?channel=${channel}`);

            eventSource.onmessage = function (event) {
                var data = JSON.parse(event.data);
                self.stock(data.stock);
            };

            eventSource.onerror = function (event) {
                console.error('EventSource failed:', event);
                eventSource.close();
            };
        }
    });
});
