@extends('layouts.app')
@section('title','Staff Dashboard')
@section('content')
<h1 class="text-2xl font-bold mb-4">My Orders</h1>

<div class="bg-white shadow rounded p-4">
  @if($orders->count())
    <table class="w-full table-auto">
      <thead>
        <tr class="text-left">
          <th class="py-2">Order#</th>
          <th>Customer</th>
          <th>Total</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($orders as $o)
          <tr class="border-t">
            <td class="py-2">{{ $o->order_number ?? $o->shopify_order_id }}</td>
            <td>{{ $o->customer_name }}</td>
            <td>{{ $o->total_price }} {{ $o->currency }}</td>
            <td>{{ $o->status }}</td>
            <td>
              <form method="POST" action="{{ route('staff.orders.action', $o->id) }}" class="inline">
                @csrf
                <select name="action" class="border p-1">
                  <option value="confirm">Confirm</option>
                  <option value="pack">Pack</option>
                  <option value="out-for-delivery">Out for Delivery</option>
                  <option value="delivered">Delivered</option>
                  <option value="cancelled">Cancel</option>
                  <option value="returned">Return</option>
                </select>
                <button class="ml-2 bg-blue-600 text-white px-2 py-1 rounded">Go</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="mt-4">{{ $orders->links() }}</div>
  @else
    <p>No orders assigned.</p>
  @endif
</div>
@endsection
