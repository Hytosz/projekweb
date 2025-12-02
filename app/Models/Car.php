<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'title','description','price','brand','model','year','mileage','color','status','user_id'
    ];

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(Image::class)->where('is_primary', true);
    }

    /**
     * Return primary image model if any, otherwise first image, otherwise null.
     * This method is safe to call even if relations have been eager-loaded.
     */
    public function getPrimaryOrFirstImage()
    {
        // prefer loaded relations (avoid extra queries)
        if ($this->relationLoaded('images')) {
            $primary = $this->images->firstWhere('is_primary', true);
            return $primary ?: $this->images->first();
        }

        // fallback queries
        $primary = $this->primaryImage()->first();
        return $primary ?: $this->images()->first();
    }

    /**
     * Public URL to main image (with cache buster) or null.
     */
    public function mainImageUrl(): ?string
    {
        $img = $this->getPrimaryOrFirstImage();
        if (!$img) return null;
        if ($img->filename && Storage::disk('public')->exists($img->filename)) {
            $ts = $img->updated_at ? strtotime($img->updated_at) : time();
            return Storage::url($img->filename) . '?v=' . $ts;
        }
        return null;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function owner()
    {
        return $this->user();
    }
}
