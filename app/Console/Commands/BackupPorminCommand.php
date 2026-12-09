<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BackupPorminCommand extends Command
{
    protected $signature = 'pormin:backup {--keep=14 : Jumlah file backup terbaru yang disimpan}';
    protected $description = 'Mencadangkan (backup) basis data dan file unggahan penting (SK hasil observasi, uploads, foto PORSIS) ke dalam arsip ZIP.';

    public function handle(): int
    {
        if (!class_exists(ZipArchive::class)) {
            $this->error('Ekstensi PHP ZipArchive tidak tersedia.');
            return self::FAILURE;
        }

        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $timestamp = now()->format('Y-m-d_His');
        $zipPath = $backupDir . DIRECTORY_SEPARATOR . "pormin-backup-{$timestamp}.zip";

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error("Gagal membuat file backup: {$zipPath}");
            return self::FAILURE;
        }

        // 1. Backup Basis Data
        $this->addDatabaseToZip($zip);

        // 2. Backup Folder Unggahan Penting
        $directories = [
            storage_path('app/sk-hasil') => 'files/sk-hasil',
            public_path('uploads') => 'files/public-uploads',
            storage_path('app/public') => 'files/storage-public',
        ];

        $fileCount = 0;
        foreach ($directories as $sourceDir => $zipPrefix) {
            if (is_dir($sourceDir)) {
                $fileCount += $this->addDirectoryToZip($zip, $sourceDir, $zipPrefix);
            }
        }

        $zip->close();

        // 3. Bersihkan backup lama sesuai --keep
        $keep = max(1, (int) $this->option('keep'));
        $this->pruneOldBackups($backupDir, $keep);

        Log::info("Backup PORMIN berhasil dibuat: {$zipPath} ({$fileCount} file unggahan).");
        $this->info("Backup selesai: {$zipPath} ({$fileCount} file disertakan).");

        return self::SUCCESS;
    }

    private function addDatabaseToZip(ZipArchive $zip): void
    {
        $connectionName = config('database.default');
        $config = config("database.connections.{$connectionName}", []);
        $driver = $config['driver'] ?? 'mysql';

        if ($driver === 'sqlite') {
            $dbPath = $config['database'] ?? '';
            if ($dbPath !== '' && $dbPath !== ':memory:' && file_exists($dbPath)) {
                $zip->addFile($dbPath, 'database/database.sqlite');
                return;
            }
        }

        $pdo = DB::connection($connectionName)->getPdo();
        $sql = "-- PORMIN Database Backup ({$driver})\n-- Generated at: " . now()->toIso8601String() . "\n\n";

        if ($driver === 'sqlite') {
            $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($tables as $t) {
                $table = $t['name'];
                $sql .= "DROP TABLE IF EXISTS \"{$table}\";\n{$t['sql']};\n";
                $rows = $pdo->query("SELECT * FROM \"{$table}\"")->fetchAll(\PDO::FETCH_ASSOC);
                $sql .= $this->buildInsertStatements($pdo, $table, $rows, '"');
            }
        } else {
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
            $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
            foreach ($tables as $table) {
                $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_NUM);
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n" . ($createRow[1] ?? '') . ";\n";
                $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);
                $sql .= $this->buildInsertStatements($pdo, $table, $rows, '`');
            }
            $sql .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
        }

        $zip->addFromString('database/database.sql', $sql);
    }

    private function buildInsertStatements(\PDO $pdo, string $table, array $rows, string $quote): string
    {
        if (empty($rows)) {
            return "\n";
        }

        $out = '';
        $cols = array_keys($rows[0]);
        $colList = implode(', ', array_map(fn ($c) => "{$quote}{$c}{$quote}", $cols));

        foreach (array_chunk($rows, 100) as $chunk) {
            $valuesSql = [];
            foreach ($chunk as $row) {
                $vals = array_map(function ($v) use ($pdo) {
                    if ($v === null) {
                        return 'NULL';
                    }
                    return $pdo->quote((string) $v);
                }, array_values($row));
                $valuesSql[] = '(' . implode(', ', $vals) . ')';
            }
            $out .= "INSERT INTO {$quote}{$table}{$quote} ({$colList}) VALUES\n" . implode(",\n", $valuesSql) . ";\n";
        }

        return $out . "\n";
    }

    private function addDirectoryToZip(ZipArchive $zip, string $sourceDir, string $zipPrefix): int
    {
        $count = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceDir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        $baseLen = strlen(rtrim($sourceDir, DIRECTORY_SEPARATOR)) + 1;
        foreach ($iterator as $item) {
            $relPath = str_replace('\\', '/', substr($item->getPathname(), $baseLen));
            if ($relPath === '.gitignore') {
                continue;
            }
            $targetPath = $zipPrefix . '/' . $relPath;
            if ($item->isDir()) {
                $zip->addEmptyDir($targetPath);
            } else {
                $zip->addFile($item->getPathname(), $targetPath);
                $count++;
            }
        }

        return $count;
    }

    private function pruneOldBackups(string $backupDir, int $keep): void
    {
        $files = glob($backupDir . DIRECTORY_SEPARATOR . 'pormin-backup-*.zip') ?: [];
        rsort($files);
        foreach (array_slice($files, $keep) as $oldFile) {
            @unlink($oldFile);
        }
    }
}
