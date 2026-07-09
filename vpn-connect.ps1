$ErrorActionPreference = 'Stop'

$vpnName = if ($env:VPN_CONNECTION_NAME) { $env:VPN_CONNECTION_NAME } else { 'CWE-VPN' }
$server = if ($env:VPN_SERVER) { $env:VPN_SERVER } else { '203.77.250.195' }
$user = if ($env:VPN_USER) { $env:VPN_USER } else { 'vpn-cwe' }
$password = if ($env:VPN_PASSWORD) { $env:VPN_PASSWORD } else { '' }
$psk = if ($env:VPN_PSK) { $env:VPN_PSK } else { '' }
$vpnTunnelType = if ($env:VPN_TUNNEL_TYPE) { $env:VPN_TUNNEL_TYPE } else { 'Automatic' }

Write-Host "[vpn] Menjalankan koneksi VPN Windows ke $server dengan tunnel type $vpnTunnelType"

if (-not $password -or -not $psk) {
    Write-Host '[vpn] Kredensial VPN belum lengkap; lewati koneksi VPN.'
    exit 0
}

try {
    Remove-VpnConnection -Name $vpnName -Force -ErrorAction SilentlyContinue
} catch {}

Add-VpnConnection -Name $vpnName -ServerAddress $server -TunnelType $vpnTunnelType -EncryptionLevel Optional -AuthenticationMethod Chap -L2tpPsk $psk -Force | Out-Null
Set-VpnConnectionIPsecConfiguration -ConnectionName $vpnName -AuthenticationTransformConstants SHA196 -CipherTransformConstants AES256 -PfsGroup None -EncryptionMethod AES256 -IntegrityCheckMethod SHA1 -DHGroup Group2 -PassThru | Out-Null

$connection = Get-VpnConnection -Name $vpnName -ErrorAction SilentlyContinue
if (-not $connection) {
    Write-Host '[vpn] Gagal membuat profil VPN.'
    exit 1
}

if ($connection.ConnectionStatus -ne 'Connected') {
    $cmdArgs = @('rasdial', $vpnName, $user, $password)
    Write-Host "[vpn] Mencoba menghubungkan via rasdial"
    & cmd.exe /c rasdial $vpnName $user $password
}

$updated = Get-VpnConnection -Name $vpnName -ErrorAction SilentlyContinue
if ($updated -and $updated.ConnectionStatus -eq 'Connected') {
    Write-Host '[vpn] VPN berhasil terhubung.'
} else {
    Write-Host '[vpn] VPN belum terhubung; lanjutkan dengan polling jika jaringan internal sudah tersedia.'
}
