<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // ✅ Add this line

Route::get('/dashboard', function () {
    // ✅ Ensure this runs inside the closure
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user(); // ✅ Correct way to get the logged-in user

    if ($user->role === 'admin') {
        return redirect()->route('admin.orders.index');
    } elseif ($user->role === 'staff') {
        return redirect()->route('staff.dashboard');
    } else {
        return redirect('/');
    }
})->middleware(['auth'])->name('dashboard');


// keep your admin/staff routes below this
Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
});

Route::middleware(['auth','role:staff'])->prefix('staff')->group(function(){
    Route::get('dashboard', [\App\Http\Controllers\Staff\DashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';


Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
     Route::get('reports/staff-performance', [\App\Http\Controllers\Admin\ReportController::class,'staffPerformance'])->name('reports.staffPerformance');
});

Route::middleware(['auth','role:staff'])->prefix('staff')->name('staff.')->group(function(){
    Route::get('dashboard', [\App\Http\Controllers\Staff\DashboardController::class,'index'])->name('dashboard');
    Route::post('orders/{order}/action', [\App\Http\Controllers\Staff\DashboardController::class,'action'])->name('orders.action');
});
