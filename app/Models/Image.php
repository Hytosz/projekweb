<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'filename',
        'is_primary',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * URL publik gambar (public disk) + cache buster berdasarkan updated_at.
     */
    public function url(): ?string
    {
        if ($this->filename && Storage::disk('public')->exists($this->filename)) {
            $ts = $this->updated_at ? strtotime($this->updated_at) : time();
            return Storage::url($this->filename) . '?v=' . $ts;
        }
        return null;
    }
}
