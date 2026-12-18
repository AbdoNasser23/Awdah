<?php

namespace App\Models;

use App\Enums\ReportType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CaseCodeSequence extends Model
{
    public $timestamps = false;

    protected $fillable = ['type', 'year', 'last_number'];

    protected function casts(): array
    {
        return [
            'type' => ReportType::class,
            'year' => 'integer',
            'last_number' => 'integer',
        ];
    }


    public static function nextCode(ReportType $type, ?int $year = null): string
    {
        $year ??= now()->year;

        return DB::transaction(function () use ($type, $year) {
            static::query()->insertOrIgnore([
                'type' => $type->value,
                'year' => $year,
                'last_number' => 0,
            ]);

            $row = static::query()
                ->where('type', $type->value)
                ->where('year', $year)
                ->lockForUpdate()
                ->firstOrFail();

            $row->increment('last_number');

            return sprintf('AwD-%s-%d-%04d', $type->codeLetter(), $year, $row->last_number);
        });
    }
}
