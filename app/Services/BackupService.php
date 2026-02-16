<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\DB;

class BackupService
{
    protected $disk = 'local';
    protected $path = 'backups';

    public function createBackup()
    {
        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
        $path = Storage::disk($this->disk)->path($this->path . '/' . $filename);
        
        // Ensure directory exists
        if (!Storage::disk($this->disk)->exists($this->path)) {
            Storage::disk($this->disk)->makeDirectory($this->path);
        }

        $config = config('database.connections.' . config('database.default'));
        
        if (config('database.default') === 'sqlite') {
            $sourcePath = $config['database'];
            if (!file_exists($sourcePath)) {
                return [
                    'success' => false,
                    'message' => 'Database file not found.'
                ];
            }
            
            if (copy($sourcePath, $path)) {
                return [
                    'success' => true,
                    'message' => 'Backup created successfully',
                    'file' => $filename
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to copy database file.'
                ];
            }
        }

        // MySQL Backup Logic
        $dumpBinaryPath = Process::run('which mysqldump')->output();
        $dumpBinaryPath = trim($dumpBinaryPath) ?: 'mysqldump';

        $command = sprintf(
            '%s --user=%s %s --host=%s --port=%s %s > %s',
            $dumpBinaryPath,
            escapeshellarg($config['username']),
            $config['password'] ? '--password=' . escapeshellarg($config['password']) : '',
            escapeshellarg($config['host']),
            escapeshellarg($config['port']),
            escapeshellarg($config['database']),
            escapeshellarg($path)
        );

        $result = Process::run($command);

        if ($result->successful()) {
            return [
                'success' => true,
                'message' => 'Backup created successfully',
                'file' => $filename
            ];
        }

        \Illuminate\Support\Facades\Log::error('Backup failed', [
            'command' => $command,
            'output' => $result->output(),
            'error' => $result->errorOutput(),
        ]);

        return [
            'success' => false,
            'message' => 'Backup failed: ' . $result->errorOutput()
        ];
    }

    public function getBackups()
    {
        $files = Storage::disk($this->disk)->files($this->path);
        
        return collect($files)->map(function ($file) {
            return [
                'name' => basename($file),
                'size' => $this->formatBytes(Storage::disk($this->disk)->size($file)),
                'created_at' => date('Y-m-d H:i:s', Storage::disk($this->disk)->lastModified($file)),
                'path' => $file
            ];
        })->sortByDesc('created_at')->values()->all();
    }

    public function deleteBackup($filename)
    {
        if (Storage::disk($this->disk)->exists($this->path . '/' . $filename)) {
            Storage::disk($this->disk)->delete($this->path . '/' . $filename);
            return true;
        }
        return false;
    }

    public function getBackupPath($filename)
    {
        if (Storage::disk($this->disk)->exists($this->path . '/' . $filename)) {
            return Storage::disk($this->disk)->path($this->path . '/' . $filename);
        }
        return null;
    }

    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
