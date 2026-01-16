<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'shopify_order_id','shopify_store_id','order_number','customer_name','customer_phone',
        'shipping_address','total_price','currency','status','shopify_tags'
    ];

    protected $casts = [
        'shipping_address' => 'array',
    ];

    public function items() { return $this->hasMany(OrderItem::class); }
    public function assignment() { return $this->hasOne(Assignment::class); }
    public function logs() { return $this->hasMany(OrderLog::class); }
    public function store() { return $this->belongsTo(ShopifyStore::class, 'shopify_store_id'); }
}
