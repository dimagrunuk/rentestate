<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = ['from_user_id', 'to_user_id', 'message', 'is_read'];

    // Зв'язок з відправником
    public function sender()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    // Зв'язок з отримувачем
    public function receiver()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
