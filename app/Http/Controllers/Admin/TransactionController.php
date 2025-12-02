<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    /**
     * Daftar semua transaksi (admin)
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = Transaction::with(['buyer', 'car'])->orderByDesc('created_at');

        if ($q) {
            $query->whereHas('buyer', function($b) use ($q) {
                $b->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            })->orWhereHas('car', function($c) use ($q) {
                $c->where('title', 'like', "%{$q}%");
            });
        }

        $transactions = $query->paginate(20);

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Tampilkan detail transaksi (admin)
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['buyer', 'car']);
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Ubah status transaksi (admin action)
     * request body: status = pending|proses|dikirim|selesai|cancelled
     */
    public function updateStatus(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,proses,dikirim,selesai,cancelled',
        ]);

        $old = $transaction->status;
        $transaction->status = $data['status'];
        $transaction->save();

        // Optional: send notification/email to buyer here (not implemented)
        return redirect()->route('admin.transactions.show', $transaction)->with('success', "Status diubah dari [$old] → [{$transaction->status}]");
    }
}
