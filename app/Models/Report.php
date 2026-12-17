<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'status',
        'person_name',
        'national_id',
        'age',
        'gender',
        'description',
        'city',
        'area',
        'last_seen_date',
        'contact_email',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'last_seen_date' => 'date',
            'closed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ReportImage::class);
    }

    public function missingMatches(): HasMany
    {
        return $this->hasMany(ReportMatch::class, 'missing_report_id');
    }

    public function foundMatches(): HasMany
    {
        return $this->hasMany(ReportMatch::class, 'found_report_id');
    }
}
