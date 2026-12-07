<?php

namespace App\Models;

use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'Aktif';
    public const STATUS_REVIEW = 'Review';
    public const STATUS_SOLD = 'Terjual';

    public const MAX_IMAGES = 20;

    protected $fillable = ['user_id', 'judul', 'jenis', 'tahun', 'harga', 'kota', 'deskripsi', 'status', 'views', 'sold_at'];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'harga' => 'float',
            'views' => 'integer',
            'sold_at' => 'datetime',
        ];
    }

    /** Hanya iklan yang masih tersedia untuk pembeli. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function viewLogs(): HasMany
    {
        return $this->hasMany(ListingView::class);
    }
}
