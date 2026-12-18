<?php

namespace App\Http\Controllers\Auth;

use App\Enums\OtpPurpose;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Traits\ApiResponse;
use App\Models\User;
use App\Services\Auth\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(private OtpService $otpService) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'terms_accepted_at' => now(),
            ]);

            $user->setNationalId($data['national_id']);
            $user->save();

            return $user;
        });

        $this->otpService->send($user, OtpPurpose::Register);

        return $this->success(
            ['email' => $user->email],
            'تم إرسال كود التفعيل على الإيميل',
            201
        );
    }


    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user) {
            return $this->error('الكود غلط أو منتهي', 422);
        }

        if ($user->isVerified()) {
            return $this->error('الحساب متفعّل بالفعل', 409);
        }

        $this->otpService->verify($user, OtpPurpose::Register, $request->validated('code'));

        $user->forceFill(['email_verified_at' => now()])->save();

        return $this->success(null, 'تم تفعيل الحساب');
    }


        public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $token = auth('api')->attempt($credentials);

        if (! $token) {
            return $this->error('الإيميل أو الباسورد غلط', 401);
        }

        $user = auth('api')->user();

        if (! $user->isVerified()) {
            auth('api')->logout();

            return $this->error('لازم تفعّل الحساب الأول', 403);
        }

        if (! $user->is_active) {
            auth('api')->logout();

            return $this->error('الحساب موقوف', 403);
        }

        return $this->success([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 'تم تسجيل الدخول');
    }


    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if ($user && $user->isVerified() && $user->is_active) {
            $this->otpService->send($user, OtpPurpose::ResetPassword);
        }

        return $this->success(null, 'لو الإيميل مسجل، هيوصلك كود على الإيميل');
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user) {
            return $this->error('الكود غلط أو منتهي', 422);
        }

        $this->otpService->verify($user, OtpPurpose::ResetPassword, $request->validated('code'));

        $user->update(['password' => $request->validated('password')]);

        return $this->success(null, 'تم تغيير الباسورد، سجّل دخول بالباسورد الجديد');
    }

    public function me(): JsonResponse
    {
        return $this->success(
            ['user' => new UserResource(auth('api')->user())]
        );
    }

    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return $this->success(null, 'تم تسجيل الخروج');
    }

    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();

        return $this->success([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 'تم تجديد الـ token');
    }
}
