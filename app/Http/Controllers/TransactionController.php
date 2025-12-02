<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class TransactionController extends Controller
{
    public function create(Car $car)
    {
        if (($car->status ?? '') === 'sold') {
            return redirect()->route('cars.show', $car)->with('error', 'Mobil sudah terjual.');
        }

        return view('transactions.create', compact('car'));
    }

    public function store(Request $request, Car $car)
    {
        $request->validate([
            'proof' => 'required|image|max:5120',
            'amount' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();

        // upload bukti pembayaran ke disk 'public' di folder 'payments'
        $path = $request->file('proof')->store('payments', 'public');

        // tentukan nama kolom buyer/user yang ada di tabel transactions
        // prioritas: buyer_id (yang DB Anda nampaknya pakai), fallback ke user_id
        $buyerColumn = Schema::hasColumn('transactions', 'buyer_id') ? 'buyer_id' : 'user_id';

        // siapkan data untuk create
        $data = [
            $buyerColumn => $user->id,
            'car_id' => $car->id,
            'amount' => $request->input('amount', $car->price ?? 0),
            'status' => 'pending',
            'proof_filename' => $path,
        ];

        // jika model Transaction fillable tidak mengizinkan beberapa field, pastikan model diupdate
        $transaction = Transaction::create($data);

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi dibuat. Bukti pembayaran sudah diunggah.');
    }

    public function index()
    {
        $user = Auth::user();

        // gunakan kolom buyer_id jika ada
        $buyerColumn = Schema::hasColumn('transactions', 'buyer_id') ? 'buyer_id' : 'user_id';

        $transactions = Transaction::where($buyerColumn, $user->id)
            ->with('car')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $user = Auth::user();

        // allow owner (buyer) or admin
        $buyerColumn = Schema::hasColumn('transactions', 'buyer_id') ? 'buyer_id' : 'user_id';

        if ($transaction->{$buyerColumn} !== $user->id && ($user->role ?? '') !== 'admin') {
            abort(403);
        }

        $transaction->load('car', 'buyer');

        return view('transactions.show', compact('transaction'));
    }

    public function review(Request $request, Transaction $transaction)
    {
        $user = Auth::user();

        $buyerColumn = Schema::hasColumn('transactions', 'buyer_id') ? 'buyer_id' : 'user_id';

        if ($transaction->{$buyerColumn} !== $user->id) {
            abort(403);
        }

        $request->validate([
            'review' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        if ($transaction->status !== 'dikirim') {
            return back()->with('error', 'Anda hanya dapat memberi review jika status transaksi "Dikirim".');
        }

        $transaction->review = $request->input('review');
        $transaction->rating = (int) $request->input('rating');
        $transaction->status = 'selesai';
        $transaction->save();

        return redirect()->route('transactions.show', $transaction)->with('success', 'Terima kasih, review Anda sudah tersimpan. Transaksi selesai.');
    }

    // alias jika ada route yang memanggil submitReview
    public function submitReview(Request $request, Transaction $transaction)
    {
        return $this->review($request, $transaction);
    }
}
