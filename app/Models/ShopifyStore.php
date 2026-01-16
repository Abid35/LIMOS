<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ShopifyStore extends Model
{
    protected $fillable = ['shop_domain','access_token','api_version'];

    public function orders() {
        return $this->hasMany(Order::class, 'shopify_store_id');
    }
}
