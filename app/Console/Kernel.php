<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\AiCrudCommand::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        // ...existing code...
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    require_once base_path('routes/console.php');
    }
}
