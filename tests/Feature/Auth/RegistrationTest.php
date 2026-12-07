<?php

namespace Tests\Feature\Auth;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('id="birthday-picker" type="hidden" name="dob"', false)
            ->assertSee('id="privacy-agreement-details"', false)
            ->assertSee('id="password-strength"', false)
            ->assertSee('8–16 characters')
            ->assertSee('data-eye-open', false)
            ->assertSee('id="password_confirmation"', false)
            ->assertSee('pattern="(?:[+]63[0-9]{10}|09[0-9]{9})"', false)
            ->assertSee('name="privacy_agreement" value="1"', false)
            ->assertSee('Data Privacy Agreement');
    }

    public function test_registration_sends_a_code_and_does_not_create_an_account_before_verification(): void
    {
        $this->createAccountEmailTable();

        Mail::shouldReceive('raw')
            ->once()
            ->withArgs(fn (string $message): bool => preg_match('/\b\d{6}\b/', $message) === 1);

        $response = $this->post(route('register'), $this->registrationData());

        $response->assertRedirect(route('register.verify'))
            ->assertSessionHas('pending_registration', function (array $pendingRegistration): bool {
                return $pendingRegistration['details']['email'] === 'test@example.com'
                    && Hash::check('Strong1!', $pendingRegistration['details']['password'])
                    && preg_match('/^\$2y\$/', $pendingRegistration['otp_hash']) === 1;
            });

        $this->assertGuest();
        $this->assertDatabaseCount('account', 0);
    }

    public function test_registration_accepts_the_international_phone_format(): void
    {
        $this->createAccountEmailTable();

        Mail::shouldReceive('raw')
            ->once()
            ->withArgs(fn (string $message): bool => preg_match('/\b\d{6}\b/', $message) === 1);

        $this->post(route('register'), $this->registrationData('+639123456789'))
            ->assertRedirect(route('register.verify'))
            ->assertSessionHasNoErrors();
    }

    public function test_registration_rejects_invalid_phone_and_password_values(): void
    {
        $this->createAccountEmailTable();

        Mail::shouldReceive('raw')->never();

        $data = $this->registrationData('0912345678');
        $data['password'] = 'password123';
        $data['password_confirmation'] = 'password123';

        $this->from(route('register'))
            ->post(route('register'), $data)
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['phone_number', 'password']);
    }

    public function test_registration_rejects_passwords_longer_than_sixteen_characters(): void
    {
        $this->createAccountEmailTable();

        Mail::shouldReceive('raw')->never();

        $data = $this->registrationData();
        $data['password'] = 'StrongPassword1!x';
        $data['password_confirmation'] = $data['password'];

        $this->from(route('register'))
            ->post(route('register'), $data)
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('password');
    }

    public function test_registration_requires_a_non_whitespace_special_character(): void
    {
        $this->createAccountEmailTable();

        Mail::shouldReceive('raw')->never();

        $data = $this->registrationData();
        $data['password'] = 'Strong 1';
        $data['password_confirmation'] = $data['password'];

        $this->from(route('register'))
            ->post(route('register'), $data)
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('password');
    }

    public function test_registration_verification_screen_requires_pending_registration(): void
    {
        $this->get(route('register.verify'))
            ->assertRedirect(route('register'));
    }

    public function test_registration_verification_screen_shows_the_pending_email(): void
    {
        $this->withSession([
            'pending_registration' => [
                'details' => ['email' => 'test@example.com'],
                'otp_hash' => Hash::make('123456'),
                'expires_at' => now()->addMinutes(10)->timestamp,
            ],
        ])->get(route('register.verify'))
            ->assertOk()
            ->assertSee('test@example.com')
            ->assertSee(route('register.verify.submit'))
            ->assertSee(route('register.verify.resend'));
    }

    public function test_incorrect_registration_code_does_not_authenticate_the_visitor(): void
    {
        $this->withSession([
            'pending_registration' => [
                'details' => ['email' => 'test@example.com'],
                'otp_hash' => Hash::make('654321'),
                'expires_at' => now()->addMinutes(10)->timestamp,
            ],
        ])->from(route('register.verify'))
            ->post(route('register.verify.submit'), ['otp' => '123456'])
            ->assertRedirect(route('register.verify'))
            ->assertSessionHasErrors('otp');

        $this->assertGuest();
    }

    public function test_expired_registration_code_clears_the_pending_registration(): void
    {
        $this->withSession([
            'pending_registration' => [
                'details' => ['email' => 'test@example.com'],
                'otp_hash' => Hash::make('123456'),
                'expires_at' => now()->subSecond()->timestamp,
            ],
        ])->post(route('register.verify.submit'), ['otp' => '123456'])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('pending_registration');
    }

    private function createAccountEmailTable(): void
    {
        Schema::create('account', function (Blueprint $table): void {
            $table->increments('account_id');
            $table->string('email')->unique();
        });
    }

    private function registrationData(string $phoneNumber = '09123456789'): array
    {
        return [
            'name' => 'Test User',
            'region' => 'Metro Manila',
            'city' => 'Manila',
            'barangay' => 'Ermita',
            'street' => '42 Cycle Lane',
            'email' => 'test@example.com',
            'phone_number' => $phoneNumber,
            'password' => 'Strong1!',
            'password_confirmation' => 'Strong1!',
            'privacy_agreement' => '1',
        ];
    }
}
