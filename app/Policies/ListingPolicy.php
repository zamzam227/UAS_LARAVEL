<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    /** Ubah status / hapus: hanya pemilik iklan atau admin. */
    public function manage(User $user, Listing $listing): Response
    {
        return $user->id === $listing->user_id || $user->isAdmin()
            ? Response::allow()
            : Response::deny('Anda tidak berhak mengelola iklan ini.');
    }
}
