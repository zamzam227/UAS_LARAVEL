<?php

namespace App\Models;

use Database\Factories\InspectorFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspector extends Model
{
    /** @use HasFactory<InspectorFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'Tersedia';

    protected $fillable = [
        'nama', 'kota', 'spesialis', 'pengalaman_tahun', 'tarif_motor', 'tarif_mobil',
        'rating', 'jumlah_inspeksi', 'kontak', 'bio', 'status',
    ];

    protected function casts(): array
    {
        return [
            'pengalaman_tahun' => 'integer',
            'tarif_motor' => 'float',
            'tarif_mobil' => 'float',
            'rating' => 'float',
            'jumlah_inspeksi' => 'integer',
        ];
    }

    /** Pembeli hanya melihat inspektor yang berstatus Tersedia. */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE)
            ->orderByDesc('rating')
            ->orderByDesc('jumlah_inspeksi');
    }
}
