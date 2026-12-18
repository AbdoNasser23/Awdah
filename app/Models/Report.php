<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Support\ArabicText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasUuids, SoftDeletes;


    protected $fillable = [
        'type',
        'person_name',
        'short_name',
        'age',
        'gender',
        'description',
        'relation',
        'governorate',
        'area',
        'happened_at',
        'handover_location',
    ];


    protected $hidden = ['person_name'];

    protected $attributes = [
        'status' => 'draft',
    ];

    protected function casts(): array
    {
        return [
            'type' => ReportType::class,
            'status' => ReportStatus::class,
            'gender' => Gender::class,
            'age' => 'integer',
            'happened_at' => 'datetime',
            'ai_indexed_at' => 'datetime',
            'published_at' => 'datetime',
            'closed_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'last_reminder_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Report $report) {
            $report->search_text = ArabicText::normalize(
                implode(' ', array_filter([$report->short_name, $report->area, $report->governorate]))
            );
        });
    }



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ReportImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ReportImage::class)->where('is_primary', true);
    }

    public function matchesAsMissing(): HasMany
    {
        return $this->hasMany(ReportMatch::class, 'missing_report_id');
    }

    public function matchesAsFound(): HasMany
    {
        return $this->hasMany(ReportMatch::class, 'found_report_id');
    }



    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ReportStatus::Published->value);
    }

    public function scopeOfType(Builder $query, ReportType $type): Builder
    {
        return $query->where('type', $type->value);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = ArabicText::normalize($term);

        if ($term === '') {
            return $query;
        }

        return $query->where('search_text', 'like', '%'.addcslashes($term, '%_\\').'%');
    }



    public function isMissing(): bool
    {
        return $this->type === ReportType::Missing;
    }

    public function isFound(): bool
    {
        return $this->type === ReportType::Found;
    }

    public function isDraft(): bool
    {
        return $this->status === ReportStatus::Draft;
    }

    public function isPublished(): bool
    {
        return $this->status === ReportStatus::Published;
    }

    public function isClosed(): bool
    {
        return $this->status === ReportStatus::Found;
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }
}
