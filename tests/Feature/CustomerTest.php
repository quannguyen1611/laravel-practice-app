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

	public function test_staff_cannot_delete_customers(): void
	{
		$staff = User::factory()->create(['is_admin' => false]);
		$customer = Customer::create(['name' => 'Test Co']);

		$response = $this->actingAs($staff)->delete("/customers/{$customer->id}");

		$response->assertForbidden();
		$this->assertDatabaseHas('customers', ['id' => $customer->id]);
	}

	public function test_admin_cannot_delete_customer_with_devices(): void
	{
		$admin = User::factory()->create(['is_admin' => true]);
		$customer = Customer::create(['name' => 'Test Co']);
		$customer->devices()->create(['mac_address' => 'AA:BB:CC:00:00:99']);

		$response = $this->actingAs($admin)->delete("/customers/{$customer->id}");

		$response->assertSessionHas('error');
		$this->assertDatabaseHas('customers', ['id' => $customer->id]);
	}

	public function test_admin_can_delete_customer_without_devices(): void
	{
		$admin = User::factory()->create(['is_admin' => true]);
		$customer = Customer::create(['name' => 'Empty Co']);

		$response = $this->actingAs($admin)->delete("/customers/{$customer->id}"); 

		$response->assertRedirect('/customers');
		$this->assertDatabaseMissing('customers', ['id' => $customer->id]);
	}
}