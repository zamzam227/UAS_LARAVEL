<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingView extends Model
{
    public $timestamps = false;

    protected $fillable = ['listing_id'];

    protected function casts(): array
    {
        return ['viewed_at' => 'datetime'];
    }
}
