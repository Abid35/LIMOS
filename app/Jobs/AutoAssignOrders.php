<?php
namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\User;
use App\Models\Assignment;
use App\Services\ShopifyService;
use Exception;

class AutoAssignOrders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $storeId;

    public function __construct($storeId)
    {
        $this->storeId = $storeId;
    }

    public function handle()
    {
        $orders = Order::where('shopify_store_id', $this->storeId)
                       ->where('status', 'unassigned')
                       ->doesntHave('assignment')
                       ->get();

        $staff = User::where('role', 'staff')->where('active', true)->get();
        if ($staff->isEmpty() || $orders->isEmpty()) return;

        $i = 0;
        foreach ($orders as $order) {
            $staffMember = $staff[$i % $staff->count()];
            try {
                \DB::transaction(function() use($order,$staffMember) {
                    Assignment::create([
                        'order_id' => $order->id,
                        'staff_id' => $staffMember->id,
                        'assigned_at' => now(),
                    ]);
                    $order->update(['status' => 'assigned']);
                    $order->logs()->create([
                        'action' => 'assigned',
                        'user_id' => $staffMember->id,
                        'message' => "Auto assigned to staff id {$staffMember->id}"
                    ]);
                    // update Shopify tag (best-effort)
                    try {
                        $svc = new ShopifyService($order->store);
                        $svc->updateOrderTags($order->shopify_order_id, 'assigned');
                    } catch (Exception $e) {
                        \Log::error("Shopify tag update failed: ".$e->getMessage());
                    }
                });
            } catch (Exception $e) {
                \Log::error("AutoAssignOrders error: ".$e->getMessage());
            }
            $i++;
        }
    }
}
