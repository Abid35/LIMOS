<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Assignment;
use App\Models\User;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('assignment','items')->latest()->paginate(20);
        $staff = User::where('role','staff')->get();
        return view('admin.orders.index', compact('orders','staff'));
    }

    public function show(Order $order)
    {
        $order->load('items','assignment','logs');
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        // manual reassignment
        $staffId = $request->input('staff_id');
        if ($staffId) {
            Assignment::updateOrCreate(
                ['order_id' => $order->id],
                ['staff_id' => $staffId, 'assigned_at' => now()]
            );
            $order->update(['status' => 'assigned']);
            $order->logs()->create(['action'=>'reassigned','user_id'=>auth()->id(),'message'=>"Reassigned to staff {$staffId}"]);
        }
        return back()->with('success','Order updated');
    }
}
