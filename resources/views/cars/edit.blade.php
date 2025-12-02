@extends('layouts.master')

@section('title','Edit Mobil')

@section('content')
  <div class="bg-white p-6 rounded shadow max-w-3xl mx-auto">
    <h2 class="text-xl font-semibold mb-4">Edit Mobil</h2>

    <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
      @csrf @method('PUT')

      <label class="block mb-2">Title
        <input name="title" required class="border p-2 w-full" value="{{ old('title', $car->title) }}">
      </label>

      <label class="block mb-2">Price
        <input name="price" type="number" class="border p-2 w-full" value="{{ old('price', $car->price) }}">
      </label>

      <label class="block mb-2">Description
        <textarea name="description" class="border p-2 w-full">{{ old('description', $car->description) }}</textarea>
      </label>

      {{-- Existing images: pilih primary --}}
      @if(!empty($car->images) && $car->images->count())
        <div class="mb-4">
          <div class="text-sm text-gray-600 mb-2">Gambar saat ini — pilih yang mau dijadikan utama:</div>
          <div class="grid grid-cols-4 gap-3">
            @foreach($car->images as $img)
              @php
                $imgUrl = Storage::disk('public')->exists($img->filename) ? Storage::url($img->filename) . '?v=' . ($img->updated_at ? strtotime($img->updated_at) : time()) : null;
              @endphp
              <label class="block text-center">
                @if($imgUrl)
                  <img src="{{ $imgUrl }}" class="w-full h-28 object-cover rounded mb-1">
                @else
                  <div class="w-full h-28 flex items-center justify-center bg-gray-100 rounded mb-1 text-sm text-gray-400">No image</div>
                @endif
                <div>
                  <input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }}>
                  Utama
                </div>
              </label>
            @endforeach
          </div>
        </div>
      @endif

      <label class="block mb-2">Tambah Images (bisa pilih banyak)
        <input name="images[]" type="file" multiple class="w-full">
      </label>

      <div class="mb-4">
        <label class="inline-flex items-center">
          <input type="checkbox" name="make_primary" value="1" class="mr-2">
          Jadikan upload baru sebagai gambar utama
        </label>
      </div>

      <div class="flex gap-3">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('cars.show', $car) }}" class="px-4 py-2 border rounded">Batal</a>
      </div>
    </form>
  </div>
@endsection
