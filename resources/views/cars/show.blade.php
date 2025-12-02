@extends('layouts.master')

@section('title', $car->title ?? 'Detail Mobil')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
      <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="bg-gray-50">
            @php
                $primary = $car->main_image_url ?? null;
            @endphp

            @if($primary)
                <img id="mainImg" src="{{ $primary }}" alt="{{ $car->title }}" class="w-full h-96 object-cover">
            @else
                <div class="w-full h-96 flex items-center justify-center text-gray-400">No image</div>
            @endif
        </div>

        <div class="p-6">
            {{-- Thumbnails: skip the one equal to main to avoid duplicate visual --}}
            @php
                $mainNormalized = $primary ? rtrim($primary, '/') : null;
                $thumbs = is_array($car->thumbs) ? $car->thumbs : [];
            @endphp

            @if(count($thumbs))
              <div class="flex gap-2 items-center overflow-x-auto pb-2">
                @foreach($thumbs as $thumb)
                  @php $thumbNormalized = rtrim($thumb, '/'); @endphp
                  @if($mainNormalized && $thumbNormalized === $mainNormalized)
                    @continue
                  @endif
                  <button type="button" class="thumb-btn inline-block focus:outline-none" data-src="{{ $thumb }}">
                    <img src="{{ $thumb }}" class="w-20 h-16 object-cover rounded border transition-transform transform hover:scale-105">
                  </button>
                @endforeach
              </div>
            @endif

            <h1 class="text-2xl font-bold mt-4">{{ $car->title ?? '-' }}</h1>
            <p class="mt-2 text-gray-600">{{ $car->description ?? '-' }}</p>

            <div class="grid grid-cols-2 gap-6 mt-6 text-sm text-gray-700">
                <div>
                    <div class="text-xs text-gray-500">Brand</div>
                    <div class="font-medium">{{ $car->brand ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Model</div>
                    <div class="font-medium">{{ $car->model ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Tahun</div>
                    <div class="font-medium">{{ $car->year ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Kilometer</div>
                    <div class="font-medium">{{ number_format($car->mileage ?? 0,0,',','.') }}</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Warna</div>
                    <div class="font-medium">{{ $car->color ?? '-' }}</div>
                </div>
            </div>
        </div>
      </div>
    </div>

    <aside>
      <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="text-sm text-gray-500">Rp</div>
        <div class="text-3xl text-blue-600 font-bold">Rp {{ number_format($car->price ?? 0,0,',','.') }}</div>

        <div class="mt-4">
          <div class="text-sm text-gray-600">Status: <strong>{{ ucfirst($car->status ?? 'available') }}</strong></div>
        </div>

        <div class="mt-6">
            @auth
                @if(auth()->user()->role === 'user' && ($car->status ?? '') !== 'sold')
                    <a href="{{ route('transactions.create', $car) }}" class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded">Beli Sekarang</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded">Login untuk membeli</a>
            @endauth
        </div>

        @if(auth()->check() && auth()->user()->role === 'admin')
            <div class="mt-4 flex gap-2">
                <a href="{{ route('cars.edit', $car) }}" class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded">Edit</a>
                <form method="POST" action="{{ route('cars.destroy', $car) }}" onsubmit="return confirm('Hapus mobil ini?');">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 bg-red-100 text-red-700 rounded">Hapus</button>
                </form>
            </div>
        @endif
      </div>
    </aside>
  </div>
</div>

{{-- small inline JS to swap main image when clicking thumbnails --}}
@push('scripts')
<script>
  (function(){
    document.addEventListener('click', function(e){
      const btn = e.target.closest('.thumb-btn');
      if(!btn) return;
      const src = btn.getAttribute('data-src');
      if(!src) return;
      const main = document.getElementById('mainImg');
      if(main && src !== main.src){
        main.src = src;
      }
    }, false);
  })();
</script>
@endpush

@endsection
