<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasUuids, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'terms_accepted_at',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'national_id_encrypted',
        'national_id_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'password' => 'hashed',
            'national_id_encrypted' => 'encrypted',
            'is_active' => 'boolean',
        ];
    }


    public static function hashNationalId(string $nationalId): string
    {
        return hash_hmac('sha256', $nationalId, config('app.key'));
    }

    public function setNationalId(string $nationalId): void
    {
        $this->national_id_encrypted = $nationalId;
        $this->national_id_hash = static::hashNationalId($nationalId);
    }

    public function nationalId(): string
    {
        return $this->national_id_encrypted;
    }

    public function isVerified(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function imageSearches(): HasMany
    {
        return $this->hasMany(ImageSearch::class);
    }

    public function otpCodes(): HasMany
    {
        return $this->hasMany(OtpCode::class);
    }


    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
