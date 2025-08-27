<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SiteSetting;

class SchedulerHeartbeat extends Command
{
    protected $signature = 'scheduler:heartbeat';
    protected $description = 'Record a heartbeat timestamp to detect if cron scheduler is running';

    public function handle(): int
    {
        SiteSetting::updateOrCreate(['key' => 'scheduler_last_heartbeat'], [
            'value' => now()->toDateTimeString(),
        ]);
        $this->info('Heartbeat recorded.');
        return self::SUCCESS;
    }
}


