{{-- resources/views/cars/index.blade.php --}}
@extends('layouts.master')

@section('title', 'Daftar Mobil')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Daftar Mobil</h1>
    <div class="text-sm text-gray-600">Menampilkan {{ $cars->total() ?? $cars->count() }} hasil</div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($cars as $car)
      @php
        $imgUrl = $car->thumb_url ?? null;
        if (empty($imgUrl) && !empty($car->images) && $car->images->count()) {
          $first = $car->images->first();
          if (method_exists($first, 'url')) {
            $imgUrl = $first->url();
          } elseif (!empty($first->filename)) {
            $imgUrl = \Illuminate\Support\Facades\Storage::url($first->filename) . '?v=' . ($first->updated_at ? strtotime($first->updated_at) : strtotime($car->updated_at));
          }
        }
        if (empty($imgUrl)) {
          $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#9ca3af" font-family="Arial, Helvetica, sans-serif" font-size="18">No image</text></svg>';
          $imgUrl = 'data:image/svg+xml;utf8,' . rawurlencode($svg);
        }
        $imgUrl = trim($imgUrl);
      @endphp

      <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <a href="{{ route('cars.show', $car) }}" class="block">
          <div class="w-full h-44 md:h-48 bg-gray-100 overflow-hidden">
            <img src="{{ $imgUrl }}" alt="{{ $car->title ?? $car->model }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-200 hover:scale-105">
          </div>
        </a>

        <div class="p-4">
          <h2 class="text-lg font-semibold text-gray-900 mb-1">
            <a href="{{ route('cars.show', $car) }}" class="hover:underline">{{ $car->title ?? ($car->model ?? '-') }}</a>
          </h2>

          <div class="text-blue-600 font-bold mb-3">Rp {{ number_format($car->price ?? 0,0,',','.') }}</div>

          <div class="text-xs text-gray-500 mb-3">
            {{ \Illuminate\Support\Str::limit($car->brand ?? '-', 30) }} · {{ \Illuminate\Support\Str::limit($car->model ?? '-', 30) }}
          </div>

          <div class="flex items-center gap-2">
            <a href="{{ route('cars.show', $car) }}" class="inline-block px-3 py-1 bg-green-600 text-white rounded text-sm">Lihat</a>

            @auth
              @if(auth()->user()->role === 'user' && ($car->status ?? '') !== 'sold')
                <a href="{{ route('transactions.create', $car) }}" class="inline-block px-3 py-1 bg-blue-600 text-white rounded text-sm">Beli</a>
              @endif

              @if(auth()->user()->role === 'admin')
                <a href="{{ route('cars.edit', $car) }}" class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Edit</a>

                <form action="{{ route('cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Hapus mobil ini?');" class="inline">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm">Hapus</button>
                </form>
              @endif
            @endauth
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-full">
        <div class="bg-white rounded-lg shadow-sm p-6 text-center text-gray-600">Belum ada mobil.</div>
      </div>
    @endforelse
  </div>

  <div class="mt-8">
    {{ $cars->links() }}
  </div>
</div>
@endsection
