<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use ZipArchive;

class BackupCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_pormin_backup_creates_zip_with_database_and_upload_files(): void
    {
        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);
        foreach (glob($backupDir . DIRECTORY_SEPARATOR . 'pormin-backup-*.zip') ?: [] as $old) {
            @unlink($old);
        }

        $skDir = storage_path('app/sk-hasil');
        File::ensureDirectoryExists($skDir);
        $sampleSk = $skDir . DIRECTORY_SEPARATOR . 'sample-test-sk.txt';
        File::put($sampleSk, 'dummy-sk');

        $this->artisan('pormin:backup --keep=3')
            ->assertExitCode(0);

        $archives = glob($backupDir . DIRECTORY_SEPARATOR . 'pormin-backup-*.zip') ?: [];
        $this->assertCount(1, $archives);

        $zip = new ZipArchive();
        $this->assertTrue($zip->open($archives[0]) === true);
        $this->assertNotFalse($zip->locateName('database/database.sql'));
        $this->assertNotFalse($zip->locateName('files/sk-hasil/sample-test-sk.txt'));
        $zip->close();

        // Cleanup test artifacts
        @unlink($sampleSk);
        foreach ($archives as $a) {
            @unlink($a);
        }
    }
}
