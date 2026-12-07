<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Chat & negosiasi pembeli <-> penjual, satu percakapan per (iklan, pembeli).
 */
class ChatController extends Controller
{
    /** Daftar percakapan milik user (sebagai pembeli maupun penjual). */
    public function index(Request $request): JsonResponse
    {
        $uid = $request->user()->id;

        $conversations = Conversation::forUser($uid)
            ->with(['listing.images', 'buyer', 'seller', 'latestMessage', 'latestOffer'])
            ->withCount(['messages as unread' => fn ($q) => $q->where('dibaca', false)->where('sender_id', '<>', $uid)])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $items = $conversations->map(function (Conversation $c) use ($uid) {
            $asSeller = $c->seller_id === $uid;

            return [
                'id' => $c->id,
                'listingId' => $c->listing_id,
                'title' => $c->listing->judul,
                'year' => (int) $c->listing->tahun,
                'price' => (float) $c->listing->harga,
                'image' => $c->listing->images->first()?->url,
                'asSeller' => $asSeller,
                'otherName' => $asSeller ? $c->buyer->name : $c->seller->name,
                'lastText' => $c->latestMessage?->isi,
                'lastOffer' => $c->latestOffer?->harga_tawaran,
                'unread' => (int) $c->unread,
                'lastAt' => $c->last_message_at->getTimestampMs(),
            ];
        })->values();

        return response()->json(['success' => true, 'conversations' => $items]);
    }

    /** Jumlah pesan belum dibaca (badge navbar). */
    public function unread(Request $request): JsonResponse
    {
        $uid = $request->user()->id;

        $count = Message::where('dibaca', false)
            ->where('sender_id', '<>', $uid)
            ->whereHas('conversation', fn ($q) => $q->forUser($uid))
            ->count();

        return response()->json(['success' => true, 'unread' => $count]);
    }

    /** Isi satu percakapan (pesan dengan id > after), sekaligus menandai pesan lawan bicara sebagai dibaca. */
    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        $uid = $request->user()->id;

        $this->ensureParticipant($conversation, $uid);

        $conversation->messages()
            ->where('sender_id', '<>', $uid)
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        $messages = $conversation->messages()
            ->where('id', '>', (int) $request->query('after', 0))
            ->get()
            ->map(fn (Message $m) => [
                'id' => $m->id,
                'senderId' => $m->sender_id,
                'text' => $m->isi,
                'offer' => $m->harga_tawaran,
                'createdAt' => $m->created_at->getTimestampMs(),
            ]);

        $conversation->load(['listing.images', 'buyer', 'seller']);
        $listing = $conversation->listing;

        return response()->json([
            'success' => true,
            'me' => $uid,
            'conversation' => [
                'id' => $conversation->id,
                'listingId' => $listing->id,
                'title' => $listing->judul,
                'year' => (int) $listing->tahun,
                'price' => (float) $listing->harga,
                'status' => $listing->status,
                'image' => $listing->images->first()?->url,
                'buyerId' => $conversation->buyer_id,
                'buyerName' => $conversation->buyer->name,
                'sellerId' => $conversation->seller_id,
                'sellerName' => $conversation->seller->name,
            ],
            'messages' => $messages,
        ]);
    }

    /** Mulai chat dari sebuah iklan (listingId) atau balas percakapan (conversationId). */
    public function store(SendMessageRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($request->filled('conversationId')) {
            $conversation = Conversation::findOrFail($request->integer('conversationId'));
            $this->ensureParticipant($conversation, $user->id);
        } else {
            $listing = Listing::active()->find($request->integer('listingId'));

            if (! $listing) {
                return response()->json(['success' => false, 'message' => 'Iklan tidak ditemukan atau sudah tidak aktif.'], 404);
            }

            if ($listing->user_id === $user->id) {
                return response()->json(['success' => false, 'message' => 'Anda tidak dapat chat dengan iklan milik sendiri.'], 403);
            }

            // Jika pembeli sudah pernah chat pada iklan ini, pakai percakapan yang ada.
            $conversation = Conversation::firstOrCreate(
                ['listing_id' => $listing->id, 'buyer_id' => $user->id],
                ['seller_id' => $listing->user_id]
            );
        }

        $message = DB::transaction(function () use ($conversation, $user, $request) {
            $message = $conversation->messages()->create([
                'sender_id' => $user->id,
                'isi' => $request->input('message'),
                'harga_tawaran' => $request->input('offer'),
            ]);

            $conversation->update(['last_message_at' => now()]);

            return $message;
        });

        return response()->json([
            'success' => true,
            'conversationId' => $conversation->id,
            'messageId' => $message->id,
        ]);
    }

    private function ensureParticipant(Conversation $conversation, int $userId): void
    {
        abort_unless($conversation->isParticipant($userId), 404, 'Percakapan tidak ditemukan.');
    }
}
