<?php

namespace App\Services;

class VpnConnector
{
    public function resolveConnectorScript(string $osName): string
    {
        $normalized = strtolower($osName);

        if (str_contains($normalized, 'win')) {
            return 'vpn-connect.ps1';
        }

        return 'vpn-connect.sh';
    }

    public function ensureVpnConnection(?string $osName = null): bool
    {
        $script = $this->resolveConnectorScript($osName ?? PHP_OS_FAMILY);
        $scriptPath = base_path($script);

        if (! file_exists($scriptPath)) {
            return false;
        }

        if (str_contains($script, '.ps1')) {
            $command = sprintf('powershell -NoProfile -ExecutionPolicy Bypass -File "%s"', $scriptPath);
        } else {
            $command = sprintf('bash "%s"', $scriptPath);
        }

        exec($command . ' 2>&1', $output, $exitCode);

        return $exitCode === 0;
    }
}
