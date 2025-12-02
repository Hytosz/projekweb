<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','AutoMarket')</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
  <header class="bg-white shadow">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
      <a href="{{ route('home') }}" class="font-bold text-xl text-blue-600">AutoMarket</a>

      <div class="flex items-center gap-4">
        <form action="{{ route('home') }}" method="GET" class="hidden md:flex">
          <input name="q" value="{{ request('q') }}" class="border rounded-l px-3 py-2" placeholder="Cari mobil...">
          <button class="bg-blue-600 text-white px-3 py-2 rounded-r">Cari</button>
        </form>

        @auth
          <div class="flex items-center gap-4">
            <!-- Transaksi link -->
            <a href="{{ route('transactions.index') }}" class="text-sm text-gray-700">Transaksi Saya</a>

            <!-- Nama dan role -->
            <div class="text-sm text-gray-700">
              <span class="font-medium">Halo,</span>
              <span class="ml-1">{{ auth()->user()->name ?: auth()->user()->email }}</span>
              @if(auth()->user()->isAdmin())
                <span class="ml-2 text-xs text-red-600 font-semibold">(Admin)</span>
              @endif
            </div>

            <!-- Admin quick links -->
            @if(auth()->user()->isAdmin())
              <a href="{{ route('admin.transactions.index') }}" class="text-sm text-red-600">Transaksi (Admin)</a>
              <a href="{{ route('cars.create') }}" class="text-sm text-green-600">Tambah Mobil</a>
            @endif

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 ml-2">Logout</button>
            </form>
          </div>
        @else
          <a href="{{ route('login') }}" class="text-sm text-blue-600">Login</a>
          <a href="{{ route('register') }}" class="text-sm text-green-600">Register</a>
        @endauth
      </div>
    </div>
  </header>

  <main class="container mx-auto px-4 py-8">
    @if(session('success'))
      <div class="bg-green-100 border border-green-200 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="bg-red-100 border border-red-200 text-red-800 p-3 rounded mb-4">
        {{ session('error') }}
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="text-center text-sm text-gray-500 py-6">
    &copy; {{ date('Y') }} AutoMarket
  </footer>
</body>
</html>
