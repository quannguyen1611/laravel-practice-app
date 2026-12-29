<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_devices_api_returns_only_chosen_fields(): void
    {
        $customer = Customer::create(['name' => 'Test Co']);
        $customer->devices()->create(['mac_address' => 'AA:BB:CC:00:00:01']);

        $this->getJson('/api/devices')
            ->assertOk()
            ->assertJsonPath('data.0.mac', 'AA:BB:CC:00:00:01')
            ->assertJsonPath('data.0.customer.name', 'Test Co')
            ->assertJsonMissingPath('data.0.created_at');
    }
}