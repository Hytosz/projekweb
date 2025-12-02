@extends('layouts.master')

@section('title', 'Transaksi (Admin)')

@section('content')
<div class="container px-4">
  <h1 class="text-2xl font-bold mb-4">Daftar Transaksi</h1>

  <div class="mb-4">
    <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex gap-2">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari pembeli atau judul mobil..." class="border rounded px-3 py-2 w-full">
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Cari</button>
    </form>
  </div>

  @foreach($transactions as $t)
    <div class="bg-white p-3 rounded shadow mb-3 flex justify-between items-center">
      <div>
        <div class="font-semibold">{{ $t->car->title ?? '-' }}</div>
        <div class="text-sm text-gray-600">Buyer: {{ $t->buyer->name ?? '-' }} · {{ $t->buyer->email ?? '-' }}</div>
        <div class="text-sm">Status: <strong>{{ ucfirst($t->status) }}</strong></div>
      </div>

      <div class="text-right">
        <div class="text-sm text-gray-600">{{ $t->created_at->format('d M Y H:i') }}</div>
        <a href="{{ route('admin.transactions.show', $t) }}" class="inline-block mt-2 px-3 py-1 bg-blue-100 rounded">Lihat</a>
      </div>
    </div>
  @endforeach

  <div class="mt-4">
    {{ $transactions->links() }}
  </div>
</div>
@endsection
