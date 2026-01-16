@extends('layouts.app')
@section('title','Orders - Admin')
@section('content')
<h1 class="text-2xl font-bold mb-4">Orders</h1>

<div class="bg-white shadow rounded p-4">
  <table class="w-full table-auto">
    <thead>
      <tr class="text-left">
        <th class="py-2">Order#</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
        <th>Staff</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $order)
        <tr class="border-t">
          <td class="py-2">{{ $order->order_number ?? $order->shopify_order_id }}</td>
          <td>{{ $order->customer_name }}</td>
          <td>{{ $order->total_price }} {{ $order->currency }}</td>
          <td>{{ $order->status }}</td>
          <td>{{ $order->assignment?->staff?->name ?? '-' }}</td>
          <td>
            <a class="text-blue-600 mr-2" href="{{ route('admin.orders.show', $order->id) }}">View</a>
            <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" class="inline">
              @csrf @method('PUT')
              <select name="staff_id" class="border p-1">
                <option value="">-- Assign --</option>
                @foreach($staff as $s)
                  <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
              </select>
              <button class="ml-1 bg-green-600 text-white px-2 py-1 rounded">Assign</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
