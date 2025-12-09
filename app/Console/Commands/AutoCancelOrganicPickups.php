<?php

namespace App\Console\Commands;

use App\Services\WasteService;
use Illuminate\Console\Command;

class AutoCancelOrganicPickups extends Command
{
    protected $signature = 'waste:auto-cancel-organic';
    protected $description = 'Auto-cancel organic pending pickups older than 3 days';

    public function handle(WasteService $service): int
    {
        $count = $service->autoCancelOrganicPendingOlderThan3Days();
        $this->info("Canceled {$count} organic pickups.");
        return 0;
    }
}
