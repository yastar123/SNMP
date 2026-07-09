<?php

namespace Tests\Feature;

use App\Models\AccessPoint;
use App\Models\User;
use App\Services\SnmpPoller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class AccessPointRouteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    private function superAdmin(): User
    {
        return User::create([
            'username'  => 'super_admin_test',
            'password'  => bcrypt('secret123'),
            'full_name' => 'Super Admin Test',
            'role'      => 'super_admin',
            'is_active' => true,
        ]);
    }

    public function test_create_route_is_not_captured_by_the_show_wildcard(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->get('/access-points/create');

        $response->assertOk();
        $response->assertViewIs('access-points.create');
    }

    public function test_storing_an_access_point_records_numeric_created_by(): void
    {
        $admin = $this->superAdmin();

        $response = $this->actingAs($admin)->post('/access-points', [
            'name'           => 'AP Regression Test',
            'ip_address'     => '10.0.1.99',
            'snmp_community' => 'public',
            'snmp_version'   => '2c',
            'snmp_port'      => 161,
            'is_active'      => 1,
        ]);

        $response->assertRedirect(route('access-points.index'));

        $this->assertDatabaseHas('access_points', [
            'name'       => 'AP Regression Test',
            'created_by' => $admin->id,
        ]);
    }

    public function test_manual_poll_shows_error_when_no_snmp_data_is_received(): void
    {
        $admin = $this->superAdmin();
        $ap = AccessPoint::create([
            'name'           => 'AP Poll Test',
            'ip_address'     => '10.0.1.200',
            'snmp_community' => 'public',
            'snmp_version'   => '2c',
            'snmp_port'      => 161,
            'is_active'      => true,
        ]);

        $this->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
        ]);

        $poller = $this->mock(SnmpPoller::class);
        $poller->shouldReceive('pollAll')->andReturnNull();
        $poller->shouldReceive('pollDevice')->once()->andReturn(false);

        $response = $this->actingAs($admin)->post(route('access-points.poll', $ap));

        $response->assertRedirect();
        $response->assertSessionHas('error', "Polling gagal untuk '{$ap->name}'. Tidak ada data SNMP valid yang diterima.");
    }
}
