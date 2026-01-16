<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>OMS - @yield('title')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">
  <nav class="bg-white shadow">
    <div class="container mx-auto px-4 py-3 flex justify-between">
      <a href="{{ url('/') }}" class="font-bold">OMS</a>
      <div>
        @auth
          @if(auth()->user()->isAdmin())
            <a class="mr-3" href="{{ route('admin.orders.index') }}">Admin</a>
          @endif
          @if(auth()->user()->isStaff())
            <a class="mr-3" href="{{ route('staff.dashboard') }}">My Dashboard</a>
          @endif
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button class="text-sm text-red-600">Logout</button>
          </form>
        @endauth
        @guest
          <a href="{{ route('login') }}">Login</a>
        @endguest
      </div>
    </div>
  </nav>

  <div class="container mx-auto px-4 py-6">
    @if(session('success'))
      <div class="bg-green-100 p-3 mb-4 text-green-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="bg-red-100 p-3 mb-4 text-red-700">{{ session('error') }}</div>
    @endif

    @yield('content')
  </div>
</body>
</html>
