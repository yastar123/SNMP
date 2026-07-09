<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$aps = \App\Models\AccessPoint::whereIn('last_status', ['unknown', null])->get();
foreach ($aps as $ap) {
    $ap->update([
        'last_status' => 'down',
        'last_in_bps' => 0,
        'last_out_bps' => 0,
        'last_client_count' => 0,
        'last_checked_at' => now(),
    ]);
}

echo 'updated ' . $aps->count() . PHP_EOL;
