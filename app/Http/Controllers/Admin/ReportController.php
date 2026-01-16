<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Order;

class ReportController extends Controller
{
    public function staffPerformance(Request $request)
    {
        $from = $request->input('from', now()->subMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $staff = User::where('role','staff')->get()->map(function($u) use($from,$to){
            $assigned = Assignment::where('staff_id',$u->id)->whereBetween('created_at', [$from, $to])->count();
            $delivered = Order::whereHas('assignment', fn($q)=>$q->where('staff_id',$u->id))->where('status','delivered')->whereBetween('updated_at', [$from,$to])->count();
            return [
                'id' => $u->id,
                'name' => $u->name,
                'assigned' => $assigned,
                'delivered' => $delivered,
            ];
        });

        return view('admin.reports.staff_performance', compact('staff','from','to'));
    }
}
