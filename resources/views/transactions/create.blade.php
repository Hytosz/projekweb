@extends('layouts.master')

@section('title', 'Beli Mobil')

@section('content')
<div class="container px-4">
  <a href="{{ route('cars.show', $car) }}" class="text-sm text-gray-600 mb-3 inline-block">&larr; Kembali ke detail</a>

  <div class="bg-white p-4 rounded shadow">
    <h1 class="text-xl font-bold mb-2">Beli: {{ $car->title }}</h1>

    <p class="mb-2">Harga: <strong>Rp {{ number_format($car->price ?? 0,0,',','.') }}</strong></p>

    <form action="{{ route('transactions.store', $car) }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="block mb-1">Jumlah yang dibayar (opsional)</label>
        <input type="number" name="amount" value="{{ old('amount', $car->price) }}" class="border rounded px-2 py-2 w-full">
      </div>

      <div class="mb-3">
        <label class="block mb-1">Unggah Bukti Pembayaran (foto)</label>
        <input type="file" name="proof" accept="image/*" required>
        @error('proof')
          <div class="text-red-600 text-sm">{{ $message }}</div>
        @enderror
      </div>

      <div>
        <button class="bg-green-600 text-white px-4 py-2 rounded">Kirim Bukti & Buat Transaksi</button>
        <a href="{{ route('cars.show', $car) }}" class="ml-2 text-gray-600">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
