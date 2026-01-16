@extends('layouts.app')
@section('title','Staff Performance')
@section('content')
<h1 class="text-2xl font-bold mb-4">Staff Performance ({{ $from }} to {{ $to }})</h1>

<div class="bg-white p-4 shadow rounded">
  <table class="w-full">
    <thead>
      <tr>
        <th>Name</th>
        <th>Assigned</th>
        <th>Delivered</th>
      </tr>
    </thead>
    <tbody>
      @foreach($staff as $s)
        <tr class="border-t">
          <td class="py-2">{{ $s['name'] }}</td>
          <td>{{ $s['assigned'] }}</td>
          <td>{{ $s['delivered'] }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
