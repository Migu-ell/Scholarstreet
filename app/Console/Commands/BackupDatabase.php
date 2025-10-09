<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use ZipArchive;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup {--name=backup : Name for the backup file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the SQLite database to storage/backups folder';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('═══════════════════════════════════════');
        $this->info('   ScholarStreet Database Backup');
        $this->info('═══════════════════════════════════════');
        $this->newLine();

        // Get database configuration
        $dbConnection = config('database.default');
        $dbName = config("database.connections.{$dbConnection}.database");
        $dbHost = config("database.connections.{$dbConnection}.host");
        $dbPort = config("database.connections.{$dbConnection}.port");
        $dbUser = config("database.connections.{$dbConnection}.username");
        $dbPassword = config("database.connections.{$dbConnection}.password");

        if ($dbConnection !== 'mysql') {
            $this->error("❌ This command only supports MySQL databases. Current connection: {$dbConnection}");
            return 1;
        }

        // Create backups directory if it doesn't exist
        $backupDir = storage_path('backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
            $this->info('📁 Created backups directory');
        }

        // Generate backup filename
        $name = $this->option('name');
        $timestamp = date('Y-m-d_His');
        $backupFileName = "{$name}_{$timestamp}.sql";
        $backupPath = $backupDir . '\\' . $backupFileName;

        // Build mysqldump command
        $mysqldumpPath = 'C:\\xampp\\mysql\\bin\\mysqldump.exe'; // XAMPP default path
        
        // Check if mysqldump exists
        if (!file_exists($mysqldumpPath)) {
            $this->error('❌ mysqldump not found at: ' . $mysqldumpPath);
            $this->warn('💡 Please ensure XAMPP is installed or update the path in BackupDatabase.php');
            return 1;
        }

        // Build command with password handling
        $command = "\"{$mysqldumpPath}\" -h{$dbHost} -P{$dbPort} -u{$dbUser}";
        if (!empty($dbPassword)) {
            $command .= " -p{$dbPassword}";
        }
        $command .= " {$dbName} > \"{$backupPath}\"";

        $this->info("📦 Creating backup of database: {$dbName}");
        $this->newLine();

        // Execute backup
        try {
            exec($command, $output, $returnCode);
            
            if ($returnCode !== 0 || !File::exists($backupPath)) {
                $this->error('❌ Backup failed. Please check your database credentials.');
                return 1;
            }

            $fileSize = $this->formatBytes(File::size($backupPath));
            
            $this->newLine();
            $this->info('✅ Database backed up successfully!');
            $this->newLine();
            $this->table(
                ['Detail', 'Value'],
                [
                    ['Database', $dbName],
                    ['Backup File', $backupFileName],
                    ['Location', $backupPath],
                    ['File Size', $fileSize],
                    ['Date', date('F j, Y g:i A')],
                ]
            );
            
            // List all backups
            $this->newLine();
            $this->listBackups($backupDir);
            
            $this->newLine();
            $this->info('💡 Tip: Store this backup in a safe location (USB drive, cloud storage, etc.)');
            $this->info('💡 You can also backup via phpMyAdmin: Select database > Export > Go');
            $this->newLine();
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Backup failed: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * List all existing backups
     */
    private function listBackups($backupDir)
    {
        $backups = File::files($backupDir);
        
        if (count($backups) === 0) {
            $this->warn('No backups found.');
            return;
        }

        $this->info('📦 All Backups (' . count($backups) . ' total):');
        
        $backupList = [];
        foreach ($backups as $backup) {
            $backupList[] = [
                basename($backup),
                $this->formatBytes(File::size($backup)),
                date('Y-m-d H:i:s', File::lastModified($backup))
            ];
        }

        $this->table(['Filename', 'Size', 'Created'], $backupList);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
