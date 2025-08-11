<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    // ...

    // Relation vers User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation vers Messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
    
}
