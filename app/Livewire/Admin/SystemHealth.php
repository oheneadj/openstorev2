<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Services\BackupService;
use App\Models\Setting;
use App\Jobs\CreateBackupJob;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class SystemHealth extends Component
{
    public $scheduleType = 'once'; // once, recurring
    public $scheduleDate;
    public $scheduleTime;
    public $scheduleFrequency = 'daily';

    public function mount()
    {
        $this->scheduleDate = now()->addHour()->format('Y-m-d\TH:i');
        $this->scheduleTime = '00:00';
    }

    public function saveSchedule()
    {
        $this->validate([
            'scheduleType' => 'required|in:once,recurring',
            'scheduleDate' => 'required_if:scheduleType,once|date|after:now',
            'scheduleTime' => 'required_if:scheduleType,recurring',
            'scheduleFrequency' => 'required_if:scheduleType,recurring|in:daily,weekly,monthly',
        ]);

        if ($this->scheduleType === 'once') {
            \App\Models\BackupSchedule::create([
                'frequency' => 'once',
                'scheduled_at' => $this->scheduleDate,
                'is_active' => true,
            ]);
        } else {
            // Deactivate existing recurring schedules of same frequency to avoid duplicates (optional, but good for now)
            \App\Models\BackupSchedule::where('frequency', $this->scheduleFrequency)->update(['is_active' => false]);
            
            \App\Models\BackupSchedule::create([
                'frequency' => $this->scheduleFrequency,
                'time' => $this->scheduleTime,
                'is_active' => true,
            ]);
        }

        notify()->success('Backup schedule saved.');
        
        $this->reset(['scheduleDate', 'scheduleTime']);
        $this->scheduleDate = now()->addHour()->format('Y-m-d\TH:i');
    }

    public function deleteSchedule($id)
    {
        \App\Models\BackupSchedule::find($id)->delete();
        notify()->success('Schedule removed.');
    }

    public function createBackup(BackupService $backupService)
    {
        CreateBackupJob::dispatch(auth()->user());
        
        notify()->success('Backup process started in background.');
    }

    public function downloadBackup(BackupService $backupService, $filename)
    {
        $path = $backupService->getBackupPath($filename);
        if ($path) {
            return response()->download($path);
        }
        
        notify()->error('Backup file not found.');
    }

    public function deleteBackup(BackupService $backupService, $filename)
    {
        if ($backupService->deleteBackup($filename)) {
            notify()->success('Backup deleted.');
        }
    }

    public function getHealthData(BackupService $backupService)
    {
        // ... (Existing Disk Logic) ...
        $totalDisk = disk_total_space('/');
        $freeDisk = disk_free_space('/');
        $usedDisk = $totalDisk - $freeDisk;
        $diskPercentage = ($usedDisk / $totalDisk) * 100;

        // ... (Existing DB/Cache Logic) ...
        $dbStatus = true;
        try {
            DB::connection()->getPdo();
        } catch (\Exception $e) {
            $dbStatus = false;
        }

        $cacheStatus = true;
        try {
            Cache::put('health_check', true, 10);
            $cacheStatus = Cache::get('health_check');
        } catch (\Exception $e) {
            $cacheStatus = false;
        }

        // Operational Metrics
        $queueSize = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();
        
        // Error Logs (Last 5 lines containing "local.ERROR")
        $logs = [];
        $logPath = storage_path('logs/laravel.log');
        if (file_exists($logPath)) {
            $lines = file($logPath);
            $lines = array_reverse($lines);
            foreach ($lines as $line) {
                if (str_contains($line, '.ERROR')) {
                    $logs[] = substr($line, 0, 200) . '...';
                    if (count($logs) >= 3) break;
                }
            }
        }

        // Performance Metrics
        $slowRequests = DB::table('performance_metrics')
            ->where('type', 'request')
            ->orderByDesc('duration_ms')
            ->limit(5)
            ->get();

        $slowQueries = DB::table('performance_metrics')
            ->where('type', 'query')
            ->orderByDesc('duration_ms')
            ->limit(5)
            ->get();

        return [
            'disk' => [
                'total' => $this->formatBytes($totalDisk),
                'used' => $this->formatBytes($usedDisk),
                'free' => $this->formatBytes($freeDisk),
                'percentage' => round($diskPercentage, 2),
                'status' => $diskPercentage > 90 ? 'critical' : ($diskPercentage > 75 ? 'warning' : 'healthy'),
            ],
            'versions' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
                'os' => PHP_OS_FAMILY,
            ],
            'services' => [
                'database' => $dbStatus,
                'cache' => $cacheStatus,
            ],
            'queues' => [
                'pending' => $queueSize,
                'failed' => $failedJobs,
            ],
            'logs' => $logs,
            'backups' => $backupService->getBackups(),
            'schedules' => \App\Models\BackupSchedule::where('is_active', true)->orderBy('created_at', 'desc')->get(),
            'performance' => [
                'requests' => $slowRequests,
                'queries' => $slowQueries,
            ]
        ];
    }

    public function refresh()
    {
        // Just to trigger a re-render
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    public function render(BackupService $backupService)
    {
        return view('livewire.admin.system-health', [
            'health' => $this->getHealthData($backupService)
        ]);
    }
}
