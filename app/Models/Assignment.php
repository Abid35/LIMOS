<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['order_id','staff_id','assigned_at'];

    public function order() { return $this->belongsTo(Order::class); }
    public function staff() { return $this->belongsTo(\App\Models\User::class, 'staff_id'); }
}
