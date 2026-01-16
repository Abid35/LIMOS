<?php
namespace App\Services;
use GuzzleHttp\Client;

class ShopifyService
{
    protected $client;
    protected $store;

    public function __construct($store)
    {
        $this->store = $store;
        $this->client = new Client([
            'base_uri' => "https://{$store->shop_domain}/admin/api/{$store->api_version}/",
            'headers' => [
                'X-Shopify-Access-Token' => $store->access_token,
                'Accept' => 'application/json',
            ],
            'timeout' => 30,
        ]);
    }

    public function fetchOrders($params = ['status' => 'any', 'limit' => 50])
    {
        $res = $this->client->get('orders.json', ['query' => $params]);
        $data = json_decode($res->getBody(), true);
        return $data['orders'] ?? [];
    }

    public function updateOrderTags($shopifyOrderId, $tags)
    {
        $payload = ['order' => ['id' => $shopifyOrderId, 'tags' => $tags]];
        $res = $this->client->put("orders/{$shopifyOrderId}.json", ['json' => $payload]);
        return json_decode($res->getBody(), true);
    }
}
