<?php

namespace Tests\Unit;

use App\Models\AccessPoint;
use App\Services\SnmpPoller;
use PHPUnit\Framework\TestCase;

class SnmpPollerTest extends TestCase
{
    public function test_resolve_snmp_backend_prefers_python_when_available(): void
    {
        $poller = new SnmpPoller();

        $this->assertSame('python', $poller->resolveSnmpBackend());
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

    public function test_resolve_default_oid_uses_unifi_recommended_values(): void
    {
        $poller = new SnmpPoller();

        $this->assertSame('1.3.6.1.2.1.2.2.1.10.12', $poller->resolveDefaultOid('oid_in_octets'));
        $this->assertSame('1.3.6.1.2.1.2.2.1.16.12', $poller->resolveDefaultOid('oid_out_octets'));
        $this->assertSame('1.3.6.1.2.1.2.2.1.8.12', $poller->resolveDefaultOid('oid_if_status'));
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
