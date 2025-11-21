<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Message;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
{
    $user = Auth::user();
    
    $chats = $user->chats()->with(['users', 'messages' => function($query) {
        $query->latest()->limit(1);
    }])->get();

    return view('chats.index', compact('chats'));
}

    public function create()
    {
        return view('chats.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:private,group',
            'title' => 'required_if:type,group|string|max:255',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $chat = Chat::create([
            'type' => $request->type,
            'title' => $request->type === 'group' ? $request->title : null,
        ]);

        $participants = collect($request->user_ids)
            ->push(Auth::id())
            ->unique()
            ->map(function($userId) use ($chat) {
                return [
                    'user_id' => $userId,
                    'chat_id' => $chat->id,
                    'joined_at' => now(),
                ];
            });

        Participant::insert($participants->toArray());

        return redirect()->route('chats.show', $chat);
    }

    public function show(Chat $chat)
{
    $user = Auth::user();
    
    if (!$chat->participants()->where('user_id', $user->id)->exists()) {
        abort(403);
    }

    $messages = $chat->messages()->with('user')->latest()->paginate(20);

    if (request()->ajax()) {
        return view('chats.partials.messages', compact('messages'));
    }

    return view('chats.show', compact('chat', 'messages'));
}

    public function sendMessage(Request $request, Chat $chat)
{
    \Log::info('=== SEND MESSAGE START ===');
    \Log::info('Request data:', $request->all());
    \Log::info('Auth user:', ['id' => Auth::id(), 'name' => Auth::user()->name]);
    \Log::info('Chat:', ['id' => $chat->id, 'title' => $chat->title]);

    // Проста валідація
    if (empty($request->content)) {
        return response()->json(['error' => 'Content is required'], 422);
    }

    try {
        $message = Message::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'chat_id' => $chat->id,
        ]);

        \Log::info('Message created successfully:', [
            'id' => $message->id, 
            'content' => $message->content,
            'user_id' => $message->user_id,
            'chat_id' => $message->chat_id
        ]);

        $message->load('user');

        \Log::info('Message with user:', ['user_name' => $message->user->name]);
        return response()->json([
            'success' => true,
            'message' => $message
        ]);

    } catch (\Exception $e) {
        \Log::error('Error creating message:', ['error' => $e->getMessage()]);
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
}