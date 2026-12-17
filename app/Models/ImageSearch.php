<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImageSearch extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'image_url',
        'face_embedding',
        'search_type',
        'results_snapshot',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'face_embedding' => 'array',
            'results_snapshot' => 'array',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
