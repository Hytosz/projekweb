@extends('layouts.master')

@section('title', 'Tambah Mobil')

@section('content')
<div class="container px-4">
  <h1 class="text-2xl font-bold mb-4">Tambah Mobil</h1>

  @if ($errors->any())
    <div class="bg-red-100 p-3 rounded mb-4">
      <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
    @csrf

    <div class="mb-3">
      <label class="block mb-1">Judul</label>
      <input type="text" name="title" value="{{ old('title') }}" class="w-full border rounded px-2 py-2">
    </div>

    <div class="mb-3">
      <label class="block mb-1">Deskripsi</label>
      <textarea name="description" class="w-full border rounded px-2 py-2" rows="4">{{ old('description') }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
      <div>
        <label class="block mb-1">Harga</label>
        <input type="number" name="price" value="{{ old('price') }}" class="w-full border rounded px-2 py-2">
      </div>
      <div>
        <label class="block mb-1">Brand</label>
        <input type="text" name="brand" value="{{ old('brand') }}" class="w-full border rounded px-2 py-2">
      </div>
      <div>
        <label class="block mb-1">Model</label>
        <input type="text" name="model" value="{{ old('model') }}" class="w-full border rounded px-2 py-2">
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-3">
      <div>
        <label class="block mb-1">Tahun</label>
        <input type="text" name="year" value="{{ old('year') }}" class="w-full border rounded px-2 py-2">
      </div>
      <div>
        <label class="block mb-1">Kilometer</label>
        <input type="number" name="mileage" value="{{ old('mileage') }}" class="w-full border rounded px-2 py-2">
      </div>
      <div>
        <label class="block mb-1">Warna</label>
        <input type="text" name="color" value="{{ old('color') }}" class="w-full border rounded px-2 py-2">
      </div>
    </div>

    <div class="mt-3">
      <label class="block mb-1">Gambar (boleh beberapa)</label>
      <input type="file" name="images[]" multiple accept="image/*">
      <p class="text-sm text-gray-500 mt-1">Maks 3MB per file.</p>
    </div>

    <div class="mt-4">
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
      <a href="{{ route('cars.index') }}" class="ml-2 text-gray-600">Batal</a>
    </div>
  </form>
</div>
@endsection
