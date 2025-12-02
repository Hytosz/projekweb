<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'buyer_id',
        'car_id',
        'amount',
        'status',
        'proof_filename',
        'review',
        'rating',
    ];

    // relasi
    public function buyer()
    {
        return $this->belongsTo(\App\Models\User::class, 'buyer_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function car()
    {
        return $this->belongsTo(\App\Models\Car::class, 'car_id');
    }

    /**
     * Mengembalikan URL untuk bukti pembayaran (storage disk 'public').
     * Mengembalikan null jika tidak ada file.
     */
    public function proofUrl(): ?string
    {
        if (empty($this->proof_filename)) {
            return null;
        }

        // Jika path sudah absolute (misalnya berisi "http"), kembalikan langsung
        if (str_starts_with($this->proof_filename, 'http://') ||
            str_starts_with($this->proof_filename, 'https://')) {
            return $this->proof_filename;
        }

        // Gunakan Storage::url agar kompatibel dengan storage disk 'public'
        return Storage::url($this->proof_filename);
    }

    /**
     * Optional: accessor attribute -> $transaction->proof_url
     */
    public function getProofUrlAttribute(): ?string
    {
        return $this->proofUrl();
    }
}
