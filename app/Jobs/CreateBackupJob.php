<?php

namespace App\Jobs;

use App\Notifications\BackupCompleted;
use App\Services\BackupService;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CreateBackupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct(?User $user = null)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(BackupService $backupService): void
    {
        try {
            Log::info('Starting scheduled backup...');
            $result = $backupService->createBackup();

            if ($this->user) {
                $this->user->notify(new BackupCompleted($result['success'], $result['message']));
            }

            if ($result['success']) {
                Log::info('Backup completed successfully.');
            } else {
                Log::error('Backup failed: ' . $result['message']);
            }
        } catch (\Exception $e) {
            Log::error('Backup job exception: ' . $e->getMessage());
            if ($this->user) {
                $this->user->notify(new BackupCompleted(false, 'Backup failed with exception: ' . $e->getMessage()));
            }
        }
    }
}
