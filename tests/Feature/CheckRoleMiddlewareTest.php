<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckRole;
use App\Models\User;
use App\Services\SnmpPoller;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class CheckRoleMiddlewareTest extends TestCase
{
    public function test_authenticated_requests_refresh_vpn_data_before_continuing(): void
    {
        $user = new User([
            'username' => 'demo',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $poller = Mockery::mock(SnmpPoller::class);
        $poller->shouldReceive('pollAll')->once()->with(1);
        $this->app->instance(SnmpPoller::class, $poller);

        $middleware = new CheckRole();
        $response = $middleware->handle(new Request(), function () {
            return response('ok');
        });

        $this->assertSame('ok', $response->getContent());
    }
}
