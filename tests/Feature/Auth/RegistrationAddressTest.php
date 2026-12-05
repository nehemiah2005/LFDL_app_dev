<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class RegistrationAddressTest extends TestCase
{
    public function test_registration_form_uses_cascading_location_fields(): void
    {
        $response = $this->get('/register');

        $response->assertOk()
            ->assertSee('name="region"', false)
            ->assertSee('name="city"', false)
            ->assertSee('name="barangay"', false)
            ->assertSee('name="street"', false)
            ->assertSee('HOUSE NUMBER &amp; STREET', false);
    }

    public function test_registration_requires_each_location_level(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register')
            ->assertSessionHasErrors(['region', 'city', 'barangay', 'street']);
    }

    public function test_registration_requires_data_privacy_agreement(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register')
            ->assertSessionHasErrors('privacy_agreement');
    }
}
