<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_message',
        'ai_response',
    ];

    // Hubungkan relasi ke model User (opsional tapi bagus untuk relasi data)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}