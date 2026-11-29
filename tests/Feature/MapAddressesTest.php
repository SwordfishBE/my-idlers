<?php

namespace Tests\Feature;

use App\Models\IPs;
use App\Models\Locations;
use App\Models\OS;
use App\Models\Providers;
use App\Models\Server;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class MapAddressesTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_returns_both_address_families_even_with_old_cache(): void
    {
        Settings::create(['id' => 1]);
        $location = Locations::create(['name' => 'Brussels']);
        $location->forceFill(['latitude' => 50.8, 'longitude' => 4.3])->save();
        $provider = Providers::create(['name' => 'Example']);
        $os = OS::create(['name' => 'Linux']);
        \App\Models\Pricing::create(['service_id' => 'server01', 'service_type' => 1, 'currency' => 'EUR', 'price' => 5, 'term' => 1, 'as_usd' => 5, 'usd_per_month' => 5, 'next_due_date' => '2027-01-01']);
        $server = Server::create(['id' => 'server01', 'hostname' => 'server.example', 'server_type' => 1, 'os_id' => $os->id, 'location_id' => $location->id, 'provider_id' => $provider->id, 'ram' => 1024, 'disk' => 10, 'cpu' => 1]);
        IPs::insertIP($server->id, '192.0.2.1');
        IPs::insertIP($server->id, '2001:db8::1');
        Cache::put('map_data', collect([['ip' => '192.0.2.1']]), 600);
        $this->actingAs(User::factory()->create())->getJson(route('map.data'))->assertOk()
            ->assertJsonFragment(['ipv4' => ['192.0.2.1'], 'ipv6' => ['2001:db8::1']]);
    }
}
