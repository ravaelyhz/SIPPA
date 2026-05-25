<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory, Sluggable;

    // Mass Assignment diizinkan untuk semua field krusial ini
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'image',
        'body',
        'status',
    ];

    /**
     * Relasi ke model User (Pembuat Berita)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Konfigurasi otomatisasi slug dari package EloquentSluggable
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
}