@extends('layouts.master')

@section('title', 'Transaksi #'.$transaction->id)

@section('content')
<div class="container px-4">
  <a href="{{ route('admin.transactions.index') }}" class="text-sm text-gray-600 mb-3 inline-block">&larr; Kembali</a>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-white p-4 rounded shadow">
      <h2 class="font-bold text-xl mb-2">{{ $transaction->car->title ?? '-' }}</h2>

      <p class="text-sm text-gray-600 mb-3">Buyer: {{ $transaction->buyer->name ?? '-' }} ({{ $transaction->buyer->email ?? '-' }})</p>

      <p class="mb-3">Jumlah: <strong>Rp {{ number_format($transaction->amount ?? 0,0,',','.') }}</strong></p>

      <p class="mb-3">Status sekarang: <strong>{{ ucfirst($transaction->status) }}</strong></p>

      <div class="mb-4">
        <h3 class="font-semibold">Bukti Pembayaran</h3>
        @if($transaction->proofUrl())
          <a href="{{ $transaction->proofUrl() }}" target="_blank">
            <img src="{{ $transaction->proofUrl() }}" alt="Bukti Pembayaran" class="max-w-xs border rounded mt-2">
          </a>
        @else
          <div class="text-sm text-gray-500 mt-2">Belum ada bukti pembayaran.</div>
        @endif
      </div>

      <div class="mb-4">
        <h3 class="font-semibold">Review / Rating</h3>
        @if($transaction->review)
          <div class="mt-2">
            <div class="text-sm text-gray-700 mb-1">Rating: <strong>{{ $transaction->rating }}/5</strong></div>
            <div class="p-3 bg-gray-50 rounded border">{{ $transaction->review }}</div>
          </div>
        @else
          <div class="text-sm text-gray-500 mt-2">Belum ada review dari buyer.</div>
        @endif
      </div>
    </div>

    <aside class="bg-white p-4 rounded shadow">
      <form action="{{ route('admin.transactions.updateStatus', $transaction) }}" method="POST">
        @csrf
        <div class="mb-2">
          <label class="block text-sm font-medium mb-1">Ubah Status</label>
          <select name="status" class="w-full border rounded px-2 py-2">
            @php
              $statuses = ['pending' => 'Pending', 'proses' => 'Proses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'cancelled' => 'Cancelled'];
            @endphp
            @foreach($statuses as $key => $label)
              <option value="{{ $key }}" {{ $transaction->status === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="flex gap-2">
          <button class="bg-blue-600 text-white px-3 py-2 rounded">Simpan</button>
          <a href="{{ route('admin.transactions.index') }}" class="px-3 py-2 border rounded">Batal</a>
        </div>
      </form>
    </aside>
  </div>
</div>
@endsection
