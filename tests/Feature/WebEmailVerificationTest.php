<?php

namespace Tests\Feature;

use App\Mail\Mailer;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WebEmailVerificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_new_web_accounts_stay_signed_out_until_the_session_otp_is_verified(): void
    {
        Mail::fake();

        $this->post('/auth/signup', [
            'fName' => 'Ada',
            'lName' => 'Okafor',
            'email' => 'ada.web@example.com',
            'number' => '08031239870',
            'password' => 'Secret123!',
            'confirmPassword' => 'Secret123!',
        ])->assertRedirect(route('viewing'));

        $this->assertGuest();

        $user = User::where('email', 'ada.web@example.com')->firstOrFail();
        $this->assertSame('inactive', $user->status);
        $this->assertNull($user->email_verified_at);

        $otp = null;
        Mail::assertSent(Mailer::class, function (Mailer $mail) use (&$otp) {
            $otp = $mail->mailData['OTP'] ?? null;

            return $otp !== null;
        });

        $this->post('/auth/verify', ['otp' => (string) $otp])
            ->assertRedirect(route('signin'));

        $this->assertGuest();
        $this->assertSame('active', $user->fresh()->status);
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertNotNull($user->fresh()->wallet);
    }
}
