<?php

namespace Tests\Unit;

use App\Services\VpnConnector;
use PHPUnit\Framework\TestCase;

class VpnConnectorTest extends TestCase
{
    public function test_windows_uses_powershell_script(): void
    {
        $connector = new VpnConnector();

        $this->assertSame('vpn-connect.ps1', $connector->resolveConnectorScript('Windows'));
    }

    public function test_linux_uses_bash_script(): void
    {
        $connector = new VpnConnector();

        $this->assertSame('vpn-connect.sh', $connector->resolveConnectorScript('Linux'));
    }

    public function test_windows_script_defaults_to_automatic_tunnel_type(): void
    {
        $scriptPath = __DIR__ . '/../../vpn-connect.ps1';

        $this->assertFileExists($scriptPath);
        $this->assertStringContainsString("\$vpnTunnelType = if (\$env:VPN_TUNNEL_TYPE) { \$env:VPN_TUNNEL_TYPE } else { 'Automatic' }", file_get_contents($scriptPath));
    }
}
