<?php

function schedule(\Illuminate\Console\Scheduling\Schedule $schedule)
{
    $schedule->command('waste:auto-cancel-organic')->dailyAt('01:00');
}
