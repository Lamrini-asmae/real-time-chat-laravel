<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    protected $fillable = ['user_one_id', 'user_two_id', 'last_message_at'];

   public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public static function getOrCreateChatBetweenUsers($userOneId, $userTwoId)
    {
        $chat = self::where(function ($query) use ($userOneId, $userTwoId) {
            $query->where('user_one_id', $userOneId)
                ->where('user_two_id', $userTwoId);
        })->orWhere(function ($query) use ($userOneId, $userTwoId) {
            $query->where('user_one_id', $userTwoId)
                ->where('user_two_id', $userOneId);
        })->first();

        if (!$chat) {
            $chat = self::create([
                'user_one_id' => $userOneId,
                'user_two_id' => $userTwoId,
                'last_message_at' => now(),
            ]);
        }

        return $chat;
    }
    //this function is used to get the other user in the chat, it checks if the authenticated user is user_one or user_two and returns the other user accordingly
    public function getOtherUser()
    {
        return auth()->id() === $this->user_one_id ? $this->userTwo : $this->userOne;
    }
    // this fct is used to get the last message of the chat, it returns the latest message of the chat
    public function lastMessage()
    {
        return $this->messages()->latest()->first();
    }
    // this fct is used to format the last_message_at attribute to show the time in a more user-friendly way, it checks if the last message was sent today, yesterday or before and formats the time accordingly
    public function getLastMessageAtAttribute()
    {
        $lastMessageAt = Carbon::parse($this->attributes['last_message_at']);
        if($lastMessageAt->isToday()) {
            return $lastMessageAt->format('g:i A');
        } elseif ($lastMessageAt->isYesterday()) {
            return 'Yesterday';
        } else {
            return $lastMessageAt->format('M d');
        }
    }
    // this fct is used to check if the chat contains a specific user, it checks if the user id is either user_one_id or user_two_id and returns true if it is, otherwise it returns false
    public function isChatContainsUser($userId)
    {
        return $this->user_one_id === $userId || $this->user_two_id === $userId;
    }
}
