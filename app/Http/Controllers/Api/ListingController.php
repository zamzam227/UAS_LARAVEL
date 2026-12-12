<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use App\Models\ListingView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ListingController extends Controller
{
    /** Katalog publik: hanya iklan yang berstatus Aktif. */
    public function index(): JsonResponse
    {
        $listings = Listing::active()->with(['images', 'user'])->latest()->get();

        return response()->json([
            'success' => true,
            'listings' => ListingResource::collection($listings)->resolve(),
        ]);
    }

    /** Iklan milik penjual yang sedang login (semua status) + jumlah pembeli yang chat. */
    public function mine(Request $request): JsonResponse
    {
        $listings = $request->user()->listings()
            ->with(['images', 'user'])
            ->withCount('conversations')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'listings' => ListingResource::collection($listings)->resolve(),
        ]);
    }

    public function store(StoreListingRequest $request): JsonResponse
    {
        $saved = [];

        try {
            $listing = DB::transaction(function () use ($request, &$saved) {
                $listing = $request->user()->listings()->create([
                    'judul' => $request->input('title'),
                    'jenis' => $request->input('type'),
                    'tahun' => $request->integer('year'),
                    'harga' => $request->input('price'),
                    'kota' => $request->input('city'),
                    'deskripsi' => $request->input('desc'),
                    'status' => Listing::STATUS_ACTIVE,
                ]);

                foreach ($request->file('images') as $file) {
                    $path = $file->store('listings', 'public');
                    $saved[] = $path;
                    $listing->images()->create(['image_path' => $path]);
                }

                return $listing;
            });
        } catch (Throwable $e) {
            // Transaksi database sudah di-rollback; hapus juga foto yang sempat tersimpan.
            Storage::disk('public')->delete($saved);
            report($e);

            return response()->json(['success' => false, 'message' => 'Gagal menyimpan iklan.'], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Iklan berhasil dipublikasikan.',
            'listing' => ListingResource::make($listing->load(['images', 'user']))->resolve(),
        ], 201);
    }

    /** Bolak-balik status: Terjual <-> Aktif. */
    public function toggleSold(Listing $listing): JsonResponse
    {
        Gate::authorize('manage', $listing);

        $nowSold = $listing->status !== Listing::STATUS_SOLD;

        // Dicatat kapan terjual; kalau diaktifkan kembali, tanggal terjual dikosongkan.
        $listing->update([
            'status' => $nowSold ? Listing::STATUS_SOLD : Listing::STATUS_ACTIVE,
            'sold_at' => $nowSold ? now() : null,
        ]);

        return response()->json([
            'success' => true,
            'status' => $listing->status,
            'soldAt' => $listing->sold_at?->getTimestampMs(),
        ]);
    }

    public function destroy(Listing $listing): JsonResponse
    {
        Gate::authorize('manage', $listing);

        // File foto dihapus manual; baris database (foto, chat, view) ikut terhapus lewat cascade.
        $listing->images->each->deleteFile();
        $listing->delete();

        return response()->json(['success' => true, 'message' => 'Iklan dihapus.']);
    }

    /** Dipanggil saat pembeli membuka detail iklan: menambah jumlah kunjungan. */
    public function view(Listing $listing): JsonResponse
    {
        $counted = DB::transaction(function () use ($listing) {
            $updated = Listing::active()->whereKey($listing->id)->increment('views');

            if ($updated) {
                ListingView::create(['listing_id' => $listing->id]);
            }

            return $updated > 0;
        });

        if (! $counted) {
            return response()->json(['success' => false, 'message' => 'Iklan tidak ditemukan atau tidak aktif.'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kunjungan berhasil dicatat.',
            'listing' => ListingResource::make($listing->fresh(['images', 'user']))->resolve(),
        ]);
    }
}
