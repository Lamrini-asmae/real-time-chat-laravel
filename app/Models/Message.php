<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['chat_id', 'sender_id', 'content', 'is_read'];

    public function chat() : belongsTo
    {
        return $this->belongsTo(Chat::class);
    }
    
    public function sender() : belongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
