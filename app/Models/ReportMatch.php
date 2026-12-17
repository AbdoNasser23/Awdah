<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportMatch extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'missing_report_id',
        'found_report_id',
        'similarity_score',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'similarity_score' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    public function missingReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'missing_report_id');
    }

    public function foundReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'found_report_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
