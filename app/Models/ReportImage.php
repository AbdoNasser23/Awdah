<?php

namespace App\Models;

use App\Enums\AiStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportImage extends Model
{
    use HasUuids;

    protected $fillable = [
        'report_id',
        'image_url',
        'face_embedding',
        'ai_status',
        'is_primary',
        'sort_order',
    ];

    protected $attributes = [
        'ai_status' => 'pending',
        'is_primary' => false,
    ];

    protected $hidden = ['face_embedding'];

    protected function casts(): array
    {
        return [
            'face_embedding' => 'array',
            'ai_status' => AiStatus::class,
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
