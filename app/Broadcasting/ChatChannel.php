<?php

namespace App\Broadcasting;

use App\Models\Chat;
use App\Models\User;

class ChatChannel
{
    public function join(User $user, $chatId)
    {
        $chat = Chat::find($chatId);
        
        return $chat && $chat->participants()->where('user_id', $user->id)->exists();
    }
}