<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\ShopifyStore;
use App\Services\ShopifyService;
use App\Models\Order;
use Exception;

class FetchShopifyOrders extends Command
{
    protected $signature = 'shopify:fetch-orders';
    protected $description = 'Fetch orders from all configured Shopify stores';

    public function handle()
    {
        $stores = ShopifyStore::all();
        foreach ($stores as $store) {
            $this->info("Fetching orders for {$store->shop_domain}");
            $svc = new ShopifyService($store);
            try {
                $orders = $svc->fetchOrders(['status' => 'open', 'limit' => 50]);
                foreach ($orders as $sOrder) {
                    // check existing
                    $existing = Order::where('shopify_order_id', $sOrder['id'])->first();
                    if ($existing) {
                        $existing->update([
                            'shopify_tags' => implode(',', $sOrder['tags'] ?? []),
                            'total_price' => $sOrder['total_price'] ?? $existing->total_price,
                        ]);
                        continue;
                    }
                    $order = Order::create([
                        'shopify_order_id' => $sOrder['id'],
                        'shopify_store_id' => $store->id,
                        'order_number' => $sOrder['order_number'] ?? null,
                        'customer_name' => trim(($sOrder['customer']['first_name'] ?? '') . ' ' . ($sOrder['customer']['last_name'] ?? '')),
                        'customer_phone' => $sOrder['shipping_address']['phone'] ?? $sOrder['phone'] ?? null,
                        'shipping_address' => $sOrder['shipping_address'] ?? null,
                        'total_price' => $sOrder['total_price'] ?? 0,
                        'currency' => $sOrder['currency'] ?? null,
                        'status' => 'unassigned',
                        'shopify_tags' => implode(',', $sOrder['tags'] ?? []),
                    ]);
                    foreach ($sOrder['line_items'] as $li) {
                        $order->items()->create([
                            'title' => $li['name'] ?? ($li['title'] ?? 'Item'),
                            'quantity' => $li['quantity'] ?? 1,
                            'price' => $li['price'] ?? 0,
                        ]);
                    }
                    $order->logs()->create(['action'=>'fetched','message'=>'Fetched from Shopify']);
                }
                // dispatch assignment job for this store
                \App\Jobs\AutoAssignOrders::dispatch($store->id);
            } catch (Exception $e) {
                \Log::error("FetchShopifyOrders {$store->shop_domain} error: ".$e->getMessage());
            }
        }
        return 0;
    }
}
