<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$poller = app(\App\Services\SnmpPoller::class);
$ap = \App\Models\AccessPoint::find(26);
$result = $poller->pollDevice($ap);
echo $result ? "poll ok\n" : "poll failed\n";
echo json_encode([$ap->last_status, $ap->last_in_bps, $ap->last_out_bps, $ap->last_client_count, $ap->name], JSON_UNESCAPED_SLASHES), "\n";
