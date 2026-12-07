<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Contoh chat & negosiasi (hanya dibuat jika percakapan tersebut belum ada). */
class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'penjual@jbgarage.test')->firstOrFail();

        // [email pembeli, judul iklan, [[pengirim B/S, isi, tawaran, dibaca], ...]]
        $chats = [
            ['pembeli@jbgarage.test', 'Honda Beat', [
                ['B', 'Halo kak, Honda Beat 2021 masih tersedia? Pajaknya sampai kapan?', null, true],
                ['S', 'Halo, masih ada. Pajak hidup sampai Maret tahun depan, surat lengkap.', null, true],
                ['B', 'Boleh nego? Saya tawar segini ya kak.', 11500000, false],
            ]],
            ['pembeli2@jbgarage.test', 'Honda Scoopy', [
                ['B', 'Siang kak, Scoopy-nya bisa dilihat langsung di Cimahi hari Sabtu?', null, false],
            ]],
            ['pembeli@jbgarage.test', 'Honda PCX 160', [
                ['B', 'Apakah sudah pernah diinspeksi? Saya mau minta inspektor ikut cek.', null, true],
                ['S', 'Belum kak, silakan pilih inspektor dari daftar di website, saya siap antar unitnya.', null, false],
            ]],
        ];

        foreach ($chats as [$email, $judul, $messages]) {
            $buyer = User::where('email', $email)->firstOrFail();
            $listing = Listing::where('user_id', $seller->id)->where('judul', $judul)->firstOrFail();

            $conversation = Conversation::firstOrCreate(
                ['listing_id' => $listing->id, 'buyer_id' => $buyer->id],
                ['seller_id' => $seller->id]
            );

            if ($conversation->messages()->exists()) {
                continue;
            }

            $at = now()->subMinutes(count($messages) * 10);

            foreach ($messages as [$who, $isi, $offer, $read]) {
                $message = $conversation->messages()->create([
                    'sender_id' => $who === 'B' ? $buyer->id : $seller->id,
                    'isi' => $isi,
                    'harga_tawaran' => $offer,
                    'dibaca' => $read,
                ]);
                $message->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
                $at = $at->copy()->addMinutes(10);
            }

            $conversation->update(['last_message_at' => $at->copy()->subMinutes(10)]);
        }
    }
}
