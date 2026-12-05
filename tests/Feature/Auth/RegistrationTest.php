<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200)
            ->assertSee('id="birthday-picker" type="hidden" name="dob"', false)
            ->assertSee('id="birthday-tiles" class="birthday-tiles"', false)
            ->assertSee('id="birthday-step-title"', false)
            ->assertSee('id="privacy-agreement-details"', false)
            ->assertSeeInOrder([
                'id="privacy-policy-content"',
                'id="privacy_agreement" type="checkbox"',
            ], false)
            ->assertSee('name="privacy_agreement" value="1"', false)
            ->assertSee('required disabled class="privacy-checkbox-input"', false)
            ->assertSee('class="privacy-checkbox-box mt-0.5"', false)
            ->assertSee('Data Privacy Agreement');
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'birthday' => '1990-01-01',
            'address' => '42 Cycle Lane',
            'email' => 'test@example.com',
            'mobile' => '09123456789',
            'password' => 'password',
            'password_confirmation' => 'password',
            'privacy_agreement' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));
    }

    public function test_registration_rejects_invalid_name_and_mobile(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test <User>',
            'birthday' => '1990-01-01',
            'address' => '42 Cycle Lane',
            'email' => 'test@example.com',
            'mobile' => '091234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
            'privacy_agreement' => '1',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['name', 'mobile']);
    }
}
