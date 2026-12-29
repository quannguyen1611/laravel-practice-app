<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $response = $this->get('/customers');

        $response->assertRedirect('/login');
    }

    public function test_logged_in_users_can_see_customers(): void
    {
        $user = User::factory()->create();
        Customer::create(['name' => 'Test Co']);

        $response = $this->actingAs($user)->get('/customers');

        $response->assertOk();
        $response->assertSee('Test Co');
    }
}