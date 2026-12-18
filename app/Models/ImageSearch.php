<?php

namespace App\Models;

use App\Enums\SearchType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImageSearch extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'image_url',
        'face_embedding',
        'search_type',
        'results_snapshot',
        'expires_at',
    ];

    protected $hidden = ['face_embedding'];

    protected $attributes = [
        'search_type' => 'standard',
    ];

    protected function casts(): array
    {
        return [
            'face_embedding' => 'array',
            'search_type' => SearchType::class,
            'results_snapshot' => 'array',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expires_at', '<', now());
    }


    public function isProcessing(): bool
    {
        return $this->results_snapshot === null;
    }
}
