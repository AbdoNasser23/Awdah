<?php

namespace App\Models;

use App\Enums\MatchStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportMatch extends Model
{
    use HasUuids;

    protected $fillable = [
        'missing_report_id',
        'found_report_id',
        'similarity_score',
        'status',
        'notified_at',
        'seen_at',
        'reminded_at',
        'responded_at',
    ];
    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'similarity_score' => 'decimal:2',
            'status' => MatchStatus::class,
            'notified_at' => 'datetime',
            'seen_at' => 'datetime',
            'reminded_at' => 'datetime',
            'responded_at' => 'datetime',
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


    public function scopeForParent(Builder $query, User $user): Builder
    {
        return $query->whereHas('missingReport', fn (Builder $q) => $q->where('user_id', $user->id));
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->whereHas('missingReport', fn (Builder $q) => $q->published())
            ->whereHas('foundReport', fn (Builder $q) => $q->published());
    }

    public function scopeUndecided(Builder $query): Builder
    {
        return $query->where('status', MatchStatus::Pending->value);
    }


    public function isNew(): bool
    {
        return $this->seen_at === null;
    }

    public function isUndecided(): bool
    {
        return $this->status === MatchStatus::Pending;
    }
}
