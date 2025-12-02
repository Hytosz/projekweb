@extends('layouts.master')

@section('title', 'Transaksi Saya')

@section('content')
<div class="container px-4">
  <h1 class="text-2xl font-bold mb-4">Transaksi Saya</h1>

  @foreach($transactions as $t)
    <div class="bg-white p-3 rounded shadow mb-3 flex justify-between">
      <div>
        <div class="font-semibold">{{ $t->car->title ?? '-' }}</div>
        <div class="text-sm text-gray-600">Status: <strong>{{ ucfirst($t->status) }}</strong></div>
      </div>
      <div class="text-right">
        <a href="{{ route('transactions.show', $t) }}" class="inline-block px-3 py-1 bg-blue-100 rounded">Lihat</a>
      </div>
    </div>
  @endforeach

  {{ $transactions->links() }}
</div>
@endsection
