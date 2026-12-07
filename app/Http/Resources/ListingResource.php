<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Bentuk JSON iklan yang dipakai frontend (app.js, dashboard, jual, chat AI). */
class ListingResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'ownerId' => (int) $this->user_id,
            'ownerName' => $this->user?->name,
            'title' => $this->judul,
            'type' => $this->jenis,
            'year' => (int) $this->tahun,
            'price' => (float) $this->harga,
            'city' => $this->kota,
            'desc' => $this->deskripsi,
            'status' => $this->status,
            'views' => (int) $this->views,
            'images' => $this->images->map->url->values()->all(),
            'createdAt' => $this->created_at?->getTimestampMs(),
            // kapan ditandai terjual (ms) atau null
            'soldAt' => $this->sold_at?->getTimestampMs(),
            // hanya ada pada daftar "iklan saya" (withCount('conversations'))
            'chatCount' => $this->when(isset($this->conversations_count), fn () => (int) $this->conversations_count),
        ];
    }
}
