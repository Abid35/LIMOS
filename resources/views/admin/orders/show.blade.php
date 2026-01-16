@extends('layouts.app')
@section('title','Order Details')
@section('content')
<h1 class="text-2xl font-bold mb-4">Order Details</h1>

<div class="bg-white p-4 shadow rounded">
  <p><strong>Order#:</strong> {{ $order->order_number ?? $order->shopify_order_id }}</p>
  <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
  <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
  <p><strong>Status:</strong> {{ $order->status }}</p>
  <p><strong>Items:</strong></p>
  <ul>
    @foreach($order->items as $it)
      <li>{{ $it->title }} x {{ $it->quantity }} ({{ $it->price }})</li>
    @endforeach
  </ul>

  <h3 class="mt-4">Logs</h3>
  <ul>
    @foreach($order->logs as $log)
      <li>{{ $log->created_at }} - {{ $log->action }} - {{ $log->message }} {{ $log->user?->name ? "by {$log->user->name}" : '' }}</li>
    @endforeach
  </ul>

  <a href="{{ route('admin.orders.index') }}" class="inline-block mt-4 text-blue-600">Back</a>
</div>
@endsection
