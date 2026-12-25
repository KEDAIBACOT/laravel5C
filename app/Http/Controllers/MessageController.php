<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(private ChatService $chat) {}

    public function index(Request $request)
    {
        return view('messages.index', ['conversations' => $this->chat->conversations($request->user())]);
    }

    public function show(Request $request, Product $product, User $user)
    {
        abort_unless($this->chat->canTalk($request->user(), $product, $user), 403);

        $messages = $this->chat->between($product, $request->user(), $user)
            ->when($request->integer('after'), fn ($query, $id) => $query->where('id', '>', $id))
            ->orderBy('id')->get();
        $this->chat->markRead($product, $request->user(), $user);

        // Dipanggil berkala oleh halaman chat untuk mengambil pesan baru saja.
        if ($request->boolean('partial')) {
            return view('messages.bubbles', compact('messages'));
        }

        return view('messages.show', ['product' => $product->load('primaryImage'), 'other' => $user, 'messages' => $messages]);
    }

    public function store(Request $request, Product $product, User $user)
    {
        abort_unless($this->chat->canTalk($request->user(), $product, $user), 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);

        $product->messages()->create($data + ['sender_id' => $request->user()->id, 'receiver_id' => $user->id]);

        return redirect()->route('messages.show', [$product, $user]);
    }
}
