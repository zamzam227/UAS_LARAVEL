<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ListingImage extends Model
{
    protected $fillable = ['listing_id', 'image_path'];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    /** Foto bawaan project ada di public/assets, foto unggahan ada di disk "public". */
    public function isBundled(): bool
    {
        return str_starts_with($this->image_path, 'assets/');
    }

    public function getUrlAttribute(): string
    {
        return $this->isBundled()
            ? asset($this->image_path)
            : asset('storage/' . $this->image_path);
    }

    /** Hapus file fisik (hanya untuk foto unggahan, foto bawaan tidak disentuh). */
    public function deleteFile(): void
    {
        if (! $this->isBundled()) {
            Storage::disk('public')->delete($this->image_path);
        }
    }
}
