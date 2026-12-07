<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class BackupDatabase extends Command
{
    protected $signature = 'app:backup-db';

    protected $description = 'Backup database harian dan hapus backup lebih dari 7 hari';

    public function handle(): int
    {
        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $connection = config('database.default');
        $timestamp = now()->format('Y-m-d_H-i-s');

        if ($connection === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if (! $dbPath || ! File::exists($dbPath)) {
                $this->error('File database SQLite tidak ditemukan.');

                return self::FAILURE;
            }

            $target = "{$backupDir}/backup-{$timestamp}.sqlite";
            File::copy($dbPath, $target);
            $this->info("Backup SQLite tersimpan: {$target}");
        } elseif ($connection === 'mysql') {
            $cfg = config('database.connections.mysql');
            $target = "{$backupDir}/backup-{$timestamp}.sql";

            $result = Process::env([
                'MYSQL_PWD' => (string) ($cfg['password'] ?? ''),
            ])->run([
                'mysqldump',
                '-h', (string) ($cfg['host'] ?? '127.0.0.1'),
                '-P', (string) ($cfg['port'] ?? 3306),
                '-u', (string) ($cfg['username'] ?? 'root'),
                '--single-transaction',
                (string) ($cfg['database'] ?? ''),
            ]);

            if (! $result->successful()) {
                $this->error('Gagal menjalankan mysqldump: ' . $result->errorOutput());

                return self::FAILURE;
            }

            File::put($target, $result->output());
            $this->info("Backup MySQL tersimpan: {$target}");
        } else {
            $this->error("Driver database [{$connection}] belum didukung untuk backup otomatis.");

            return self::FAILURE;
        }

        $cutoff = now()->subDays(7)->getTimestamp();
        foreach (File::files($backupDir) as $file) {
            if ($file->getMTime() < $cutoff) {
                File::delete($file->getPathname());
            }
        }

        return self::SUCCESS;
    }
}
