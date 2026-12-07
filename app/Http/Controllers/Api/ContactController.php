<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function store(ContactRequest $request): JsonResponse
    {
        ContactMessage::create([
            'nama' => trim($request->input('name')),
            'email' => trim($request->input('email')),
            'subjek' => 'Pesan dari website',
            'pesan' => trim($request->input('message')),
        ]);

        return response()->json(['success' => true, 'message' => 'Pesan berhasil dikirim.']);
    }
}
