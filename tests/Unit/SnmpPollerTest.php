<?php

namespace Tests\Unit;

use App\Models\AccessPoint;
use App\Services\SnmpPoller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SnmpPollerTest extends TestCase
{
    use RefreshDatabase;
    public function test_resolve_snmp_backend_returns_python_or_cli_fallback(): void
    {
        $poller = new SnmpPoller();

        // 'python' is only returned when a 'py' launcher exists on the host;
        // otherwise it falls back to the CLI (snmpget) backend. Both are valid
        // depending on the environment this test runs in.
        $this->assertContains($poller->resolveSnmpBackend(), ['python', 'cli']);
    }

    public function test_should_poll_when_no_previous_check_exists(): void
    {
        $poller = new SnmpPoller();
        $ap = new class extends AccessPoint {
            public $last_checked_at;
        };
        $ap->last_checked_at = null;

        $this->assertTrue($poller->shouldPollDevice($ap));
    }

    public function test_should_poll_when_last_check_is_stale(): void
    {
        $poller = new SnmpPoller();
        $ap = new class extends AccessPoint {
            public $last_checked_at;
        };
        $ap->last_checked_at = now()->subMinutes(5);

        $this->assertTrue($poller->shouldPollDevice($ap));
    }

    public function test_should_skip_when_last_check_is_recent(): void
    {
        $poller = new SnmpPoller();
        $ap = new class extends AccessPoint {
            public $last_checked_at;
        };
        $ap->last_checked_at = now()->subSeconds(30);

        $this->assertFalse($poller->shouldPollDevice($ap, 1));
    }

    public function test_should_force_poll_when_requested_even_if_recently_checked(): void
    {
        $poller = new SnmpPoller();
        $ap = new class extends AccessPoint {
            public $last_checked_at;
        };
        $ap->last_checked_at = now()->subSeconds(30);

        $this->assertTrue($poller->shouldPollDevice($ap, 1, true));
    }

    public function test_resolve_default_oid_uses_unifi_recommended_values(): void
    {
        $poller = new SnmpPoller();

        $this->assertSame('1.3.6.1.2.1.2.2.1.10.12', $poller->resolveDefaultOid('oid_in_octets'));
        $this->assertSame('1.3.6.1.2.1.2.2.1.16.12', $poller->resolveDefaultOid('oid_out_octets'));
        $this->assertSame('1.3.6.1.2.1.2.2.1.8.12', $poller->resolveDefaultOid('oid_if_status'));
    }

    public function test_snmp_available_when_python_backend_is_available(): void
    {
        $poller = new SnmpPoller();

        $snmpAvailable = new \ReflectionMethod($poller, 'snmpAvailable');
        $snmpAvailable->setAccessible(true);

        $commandExists = new \ReflectionMethod($poller, 'commandExists');
        $commandExists->setAccessible(true);

        $expected = function_exists('snmpget')
            || $commandExists->invoke($poller, 'snmpget')
            || $commandExists->invoke($poller, 'py');

        $this->assertSame($expected, $snmpAvailable->invoke($poller));
    }

    public function test_poll_device_marks_ap_as_down_when_no_live_data_is_returned(): void
    {
        $poller = new class extends SnmpPoller {
            protected function collectLiveData(AccessPoint $ap): ?array
            {
                return null;
            }
        };

        $ap = AccessPoint::create([
            'name' => 'Test AP',
            'ip_address' => '10.0.0.1',
            'location' => 'Test',
            'snmp_community' => 'public',
            'snmp_version' => '2c',
            'snmp_port' => 161,
            'is_active' => true,
            'last_status' => 'unknown',
        ]);

        $result = $poller->pollDevice($ap);

        $this->assertFalse($result);
        $ap->refresh();
        $this->assertSame('down', $ap->last_status);
        $this->assertEquals(0, $ap->last_in_bps);
        $this->assertEquals(0, $ap->last_out_bps);
    }

    public function test_normalize_status_value_handles_common_snmp_outputs(): void
    {
        $poller = new SnmpPoller();

        $this->assertSame('up', $poller->normalizeStatusValue('INTEGER: 1'));
        $this->assertSame('down', $poller->normalizeStatusValue('INTEGER: 2'));
        $this->assertSame('up', $poller->normalizeStatusValue('1'));
        $this->assertSame('unknown', $poller->normalizeStatusValue('No Such Instance'));
    }
}
