<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function show(): View
    {
        $user = auth()->user();

        return view('profile', compact('user'));
    }

    // Memperbarui informasi profil
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],
        ]);

        // Upload foto profil
        if ($request->hasFile('avatar')) {

            // Hapus foto lama
            if ($user->avatar_path) {
                Storage::disk('public')->delete(
                    $user->avatar_path
                );
            }

            // Simpan foto baru
            $validated['avatar_path'] =
                $request->file('avatar')->store(
                    'profiles',
                    'public'
                );
        }

        unset($validated['avatar']);

        // Simpan perubahan
        $user->update($validated);

        return redirect()
            ->route('profile.show')
            ->with('status', 'Profil berhasil diperbarui!');
    }
}
