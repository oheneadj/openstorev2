<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('ims:check-low-stock')->daily();
Schedule::command('activitylog:clean')->daily();

Schedule::call(function () {
    $now = now();

    // 1. One-time schedules
    $oneTimeSchedules = \App\Models\BackupSchedule::where('frequency', 'once')
        ->where('is_active', true)
        ->where('scheduled_at', '<=', $now)
        ->whereNull('last_run_at')
        ->get();

    foreach ($oneTimeSchedules as $schedule) {
        \App\Jobs\CreateBackupJob::dispatch();
        $schedule->update(['last_run_at' => $now, 'is_active' => false]);
    }

    // 2. Recurring schedules
    $recurringSchedules = \App\Models\BackupSchedule::where('frequency', '!=', 'once')
        ->where('is_active', true)
        ->get();

    foreach ($recurringSchedules as $schedule) {
        $shouldRun = false;
        // Parse time: "14:00" -> Today 14:00
        $scheduledTime = \Carbon\Carbon::parse($schedule->time);
        
        // Simple daily check: if current time match scheduled time (within hour window)
        // And hasn't run today.
        
        // Better logic: Last run was before today's scheduled time?
        // Or simplified: Just check if last_run_at is old enough based on frequency.
        
        $lastRun = $schedule->last_run_at ? \Carbon\Carbon::parse($schedule->last_run_at) : null;
        
        if (!$lastRun) {
            $shouldRun = true;
        } else {
             switch ($schedule->frequency) {
                case 'daily':
                    $shouldRun = $lastRun->diffInDays($now) >= 1;
                    break;
                case 'weekly':
                    $shouldRun = $lastRun->diffInWeeks($now) >= 1;
                    break;
                case 'monthly':
                    $shouldRun = $lastRun->diffInMonths($now) >= 1;
                    break;
            }
        }
        
        // Check time constraint
        if ($shouldRun && $now->format('H:i') >= $schedule->time) {
             \App\Jobs\CreateBackupJob::dispatch();
             $schedule->update(['last_run_at' => $now]);
        }
    }
})->everyMinute();
