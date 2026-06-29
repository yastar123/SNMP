<?php

namespace App\Console\Commands;

use App\Services\SnmpPoller;
use Illuminate\Console\Command;

class SnmpPoll extends Command
{
    protected $signature   = 'snmp:poll';
    protected $description = 'Poll all active Access Points via SNMP';

    public function handle(SnmpPoller $poller): int
    {
        $this->info('Memulai polling SNMP...');
        $poller->pollAll();
        $this->info('Polling selesai: ' . now()->format('Y-m-d H:i:s'));
        return Command::SUCCESS;
    }
}
