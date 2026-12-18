<?php

namespace App\Services\Auth;

use App\Enums\OtpPurpose;
use App\Mail\OtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OtpService
{
    private const EXPIRES_IN_MINUTES = 10;
    private const MAX_ATTEMPTS = 5;
    private const RESEND_AFTER_SECONDS = 60;

    public function send(User $user, OtpPurpose $purpose): void
    {
        $this->ensureNotTooSoon($user, $purpose);

        OtpCode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose->value)
            ->valid()
            ->update(['used_at' => now()]);

        $plainCode = (string) random_int(100000, 999999);

        OtpCode::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'code' => Hash::make($plainCode),
            'purpose' => $purpose,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::EXPIRES_IN_MINUTES),
        ]);

        Mail::to($user->email)->send(new OtpMail($plainCode, self::EXPIRES_IN_MINUTES));
    }

    public function verify(User $user, OtpPurpose $purpose, string $code): bool
    {
        $otp = OtpCode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose->value)
            ->valid()
            ->latest()
            ->first();

        if (! $otp) {
            throw ValidationException::withMessages([
                'code' => ['الكود منتهي أو غير موجود. اطلب كود جديد.'],
            ]);
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            throw ValidationException::withMessages([
                'code' => ['عدد المحاولات خلص. اطلب كود جديد.'],
            ]);
        }

        if (! Hash::check($code, $otp->code)) {
            $otp->increment('attempts');

            throw ValidationException::withMessages([
                'code' => ['الكود غلط.'],
            ]);
        }

        $otp->update(['used_at' => now()]);

        return true;
    }

    private function ensureNotTooSoon(User $user, OtpPurpose $purpose): void
    {
        $last = OtpCode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose->value)
            ->latest()
            ->first();

        if ($last && $last->created_at->gt(now()->subSeconds(self::RESEND_AFTER_SECONDS))) {
            throw ValidationException::withMessages([
                'email' => ['استنى شوية قبل ما تطلب كود جديد.'],
            ]);
        }
    }
}
