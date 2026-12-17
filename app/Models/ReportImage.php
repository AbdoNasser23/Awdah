<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportImage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'report_id',
        'image_url',
        'face_embedding',
        'ai_status',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'face_embedding' => 'array',
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
