<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show($userId)
    {
        $otherUser = User::findOrFail($userId);

        $messages = ChatMessage::where(function($query) use ($userId) {
            $query->where('from_user_id', Auth::id())
                ->where('to_user_id', $userId);
        })->orWhere(function($query) use ($userId) {
            $query->where('from_user_id', $userId)
                ->where('to_user_id', Auth::id());
        })->orderBy('created_at', 'asc')->get();

        // Позначити повідомлення як прочитані
        ChatMessage::where('from_user_id', $userId)
            ->where('to_user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.show', compact('messages', 'otherUser'));
    }

    public function sendMessage(Request $request, $userId)
    {
        \Log::info('=== SEND MESSAGE START ===');
        \Log::info('Auth ID: ' . Auth::id());
        \Log::info('User ID: ' . $userId);
        \Log::info('Message: ' . $request->message);
        \Log::info('Request data:', $request->all());

        try {
            $request->validate([
                'message' => 'required|string|max:1000'
            ]);

            $message = ChatMessage::create([
                'from_user_id' => Auth::id(),
                'to_user_id' => $userId,
                'message' => $request->message
            ]);

            \Log::info('Message created ID: ' . $message->id);

            return response()->json(['success' => true, 'message_id' => $message->id]);

        } catch (\Exception $e) {
            \Log::error('Send message error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getNewMessages($userId)
    {
        // Простий метод для нових повідомлень
        $messages = ChatMessage::where('from_user_id', $userId)
            ->where('to_user_id', Auth::id())
            ->where('is_read', false)
            ->get();

        return response()->json($messages);
    }
    public function index()
    {
        $chats = User::where('id', '!=', Auth::id())->get();

        // Отримати кількість непрочитаних повідомлень для кожного чату
        $unreadCounts = [];
        foreach ($chats as $chat) {
            $unreadCounts[$chat->id] = ChatMessage::where('from_user_id', $chat->id)
                ->where('to_user_id', Auth::id())
                ->where('is_read', false)
                ->count();
        }

        return view('chat.index', compact('chats', 'unreadCounts'));
    }
    public function searchUsers(Request $request)
    {
        $search = $request->get('search');

        $users = User::where('id', '!=', Auth::id())
            ->when($search, function($query) use ($search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        return response()->json($users);
    }
}
