<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
 
 
    public function index(Request $request)
    {
        $authId = auth()->id();
        $selectedUserId = $request->get('user');

        $users = User::where('id', '!=', $authId)->get();

        $selectedUser = null;
        $messages = collect();

        if ($selectedUserId) {
            $selectedUser = User::findOrFail($selectedUserId);

            $messages = Message::where(function ($q) use ($selectedUserId, $authId) {
                $q->where('sender_id', $authId)
                  ->where('receiver_id', $selectedUserId);
            })->orWhere(function ($q) use ($selectedUserId, $authId) {
                $q->where('sender_id', $selectedUserId)
                  ->where('receiver_id', $authId);
            })->orderBy('id')->get();
        }

        return view('chat.index', compact('users', 'selectedUser', 'messages'));
    }

    public function send(Request $request)
    {
        return Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message
        ]);
    }

    public function fetchMessages($userId)
    {
        return Message::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())
              ->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->where('receiver_id', auth()->id());
        })->orderBy('id')->get();
    }
}


 
