<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'reviewer_name',
        'rating',
        'suasana_rating',
        'kebersihan_rating',
        'pelayanan_rating',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'suasana_rating' => 'decimal:1',
            'kebersihan_rating' => 'decimal:1',
            'pelayanan_rating' => 'decimal:1',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
