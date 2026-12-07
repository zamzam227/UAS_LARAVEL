<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Rekap stok & penjualan milik penjual yang sedang login:
 * berapa unit masih tersedia / direview / sudah terjual (per jenis) + riwayat unit terjual.
 */
class SalesController extends Controller
{
    private const KEYS = [
        Listing::STATUS_ACTIVE => 'tersedia',
        Listing::STATUS_REVIEW => 'review',
        Listing::STATUS_SOLD => 'terjual',
    ];

    public function index(Request $request): JsonResponse
    {
        $seller = $request->user();

        // Hitungan per jenis & status dalam satu query.
        $rows = $seller->listings()
            ->selectRaw('jenis, status, COUNT(*) as total, SUM(harga) as nilai')
            ->groupBy('jenis', 'status')
            ->get();

        $stock = [];
        foreach (['motor', 'mobil'] as $jenis) {
            $stock[$jenis] = ['tersedia' => 0, 'review' => 0, 'terjual' => 0, 'nilaiTerjual' => 0.0];
        }

        foreach ($rows as $row) {
            $key = self::KEYS[$row->status];
            $stock[$row->jenis][$key] = (int) $row->total;

            if ($key === 'terjual') {
                $stock[$row->jenis]['nilaiTerjual'] = (float) $row->nilai;
            }
        }

        $sold = $seller->listings()
            ->where('status', Listing::STATUS_SOLD)
            ->with(['images', 'user'])
            ->orderByDesc('sold_at')
            ->orderByDesc('id')
            ->get();

        $thisMonth = $sold->filter(fn (Listing $l) => $l->sold_at && $l->sold_at->isSameMonth(now()))->count();

        return response()->json([
            'success' => true,
            'summary' => [
                'stock' => $stock,
                'totalTersedia' => array_sum(array_column($stock, 'tersedia')),
                'totalTerjual' => array_sum(array_column($stock, 'terjual')),
                'totalNilaiTerjual' => array_sum(array_column($stock, 'nilaiTerjual')),
                'terjualBulanIni' => $thisMonth,
            ],
            'sold' => ListingResource::collection($sold)->resolve(),
        ]);
    }
}
