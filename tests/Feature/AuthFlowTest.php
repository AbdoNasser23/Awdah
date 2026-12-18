<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    private function registerPayload(array $override = []): array
    {
        return array_merge([
            'name' => 'Test',
            'email' => 'test@example.com',
            'password' => 'Pass1234',
            'password_confirmation' => 'Pass1234',
            'national_id' => '29901011234567',
            'terms_accepted' => true,
        ], $override);
    }

    public function test_register_creates_user_and_sends_otp(): void
    {
        Mail::fake();

        $this->postJson('/api/v1/auth/register', $this->registerPayload())
            ->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
        Mail::assertSent(OtpMail::class);
    }

    public function test_cannot_login_before_verifying_email(): void
    {
        Mail::fake();
        $this->postJson('/api/v1/auth/register', $this->registerPayload());

        $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Pass1234',
        ])->assertForbidden();
    }

    public function test_verify_then_login_then_me(): void
    {
        Mail::fake();
        $this->postJson('/api/v1/auth/register', $this->registerPayload());

        $code = null;
        Mail::assertSent(OtpMail::class, function (OtpMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $this->postJson('/api/v1/auth/verify-otp', [
            'email' => 'test@example.com',
            'code' => $code,
        ])->assertOk();

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'Pass1234',
        ])->assertOk()->json('data.access_token');

        $this->getJson('/api/v1/auth/me', ['Authorization' => "Bearer $token"])
            ->assertOk()
            ->assertJsonPath('data.user.email', 'test@example.com');
    }

    public function test_wrong_otp_is_rejected(): void
    {
        Mail::fake();
        $this->postJson('/api/v1/auth/register', $this->registerPayload());

        $this->postJson('/api/v1/auth/verify-otp', [
            'email' => 'test@example.com',
            'code' => '000000',
        ])->assertStatus(422);
    }

    public function test_me_requires_token(): void
    {
        $this->getJson('/api/v1/auth/me')
            ->assertUnauthorized()
            ->assertJson(['success' => false]);
    }
}
