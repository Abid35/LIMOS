<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::whereHas('assignment', function($q){
            $q->where('staff_id', auth()->id());
        })->latest()->paginate(10);

        return view('staff.dashboard', compact('orders'));
    }

    public function action(Request $request, Order $order)
    {
        $action = $request->input('action');
        $valid = ['confirm','pack','out-for-delivery','delivered','cancelled','returned'];
        if (!in_array($action, $valid)) {
            return back()->with('error','Invalid action');
        }
        $assignment = $order->assignment;
        if (!$assignment || $assignment->staff_id !== auth()->id()) {
            abort(403);
        }

        $order->update(['status' => $action]);
        $order->logs()->create(['action'=>$action,'user_id'=>auth()->id(),'message'=>"Status changed to {$action}"]);

        // update Shopify tag best-effort
        try {
            $svc = new \App\Services\ShopifyService($order->store);
            $svc->updateOrderTags($order->shopify_order_id, $action);
        } catch (\Exception $e) {
            \Log::error("Shopify sync failed: ".$e->getMessage());
        }

        return back()->with('success','Order updated.');
    }
}
