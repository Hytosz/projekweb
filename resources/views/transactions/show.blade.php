@extends('layouts.master')

@section('title', 'Transaksi #'.$transaction->id)

@section('content')
<div class="container px-4">
  <a href="{{ route('transactions.index') }}" class="text-sm text-gray-600 mb-3 inline-block">&larr; Kembali</a>

  <div class="bg-white p-4 rounded shadow">
    <h2 class="font-bold text-xl">{{ $transaction->car->title ?? '-' }}</h2>
    <p class="text-sm text-gray-600">Jumlah: Rp {{ number_format($transaction->amount ?? 0,0,',','.') }}</p>
    <p class="text-sm text-gray-600">Status: <strong>{{ ucfirst($transaction->status) }}</strong></p>

    <div class="mt-4">
      <h3 class="font-semibold">Bukti Pembayaran</h3>
      @if($transaction->proofUrl())
        <img src="{{ $transaction->proofUrl() }}" class="max-w-xs mt-2 border rounded">
      @else
        <div class="text-sm text-gray-500 mt-2">Belum ada bukti pembayaran.</div>
      @endif
    </div>

    <div class="mt-4">
      <h3 class="font-semibold">Review</h3>
      @if($transaction->review)
        <div class="p-3 bg-gray-50 rounded border">
          <div class="text-sm mb-1">Rating: <strong>{{ $transaction->rating }}</strong></div>
          <div>{{ $transaction->review }}</div>
        </div>
      @else
        @if($transaction->status === 'dikirim')
          <form action="{{ route('transactions.review', $transaction) }}" method="POST" class="mt-2">
            @csrf
            <div class="mb-2">
              <label class="block text-sm">Rating</label>
              <select name="rating" class="border rounded px-2 py-1">
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Fair</option>
                <option value="1">1 - Poor</option>
              </select>
            </div>

            <div class="mb-2">
              <label class="block text-sm">Review</label>
              <textarea name="review" rows="4" class="w-full border rounded px-2 py-1" required></textarea>
            </div>

            <button class="bg-green-600 text-white px-3 py-2 rounded">Kirim Review</button>
          </form>
        @else
          <div class="text-sm text-gray-500 mt-2">Review dapat dikirim setelah status transaksi diubah menjadi <strong>Dikirim</strong>.</div>
        @endif
      @endif
    </div>
  </div>
</div>
@endsection
