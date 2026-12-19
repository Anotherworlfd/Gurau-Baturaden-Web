<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'question',
        'answer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'tiket' => 'Tiket Masuk',
            'paket' => 'Paket Wisata',
            'gazebo' => 'Sewa Gazebo',
            default => 'Umum',
        };
    }
}
