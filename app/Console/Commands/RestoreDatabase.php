<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class RestoreDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:restore {backup? : Name of the backup file to restore}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore the SQLite database from a backup file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('═══════════════════════════════════════');
        $this->warn('   ScholarStreet Database Restore');
        $this->warn('═══════════════════════════════════════');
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

        $backupDir = storage_path('backups');
        
        if (!File::exists($backupDir)) {
            $this->error('❌ No backups directory found.');
            $this->info('💡 Create a backup first using: php artisan db:backup');
            return 1;
        }

        // Get all backup files (.sql)
        $backups = collect(File::files($backupDir))
            ->filter(fn($file) => pathinfo($file, PATHINFO_EXTENSION) === 'sql')
            ->values()
            ->all();
        
        if (count($backups) === 0) {
            $this->error('❌ No SQL backup files found.');
            $this->info('💡 Create a backup first using: php artisan db:backup');
            $this->info('💡 Or place .sql backup file in: ' . $backupDir);
            return 1;
        }

        // Let user select backup file
        $backupFile = $this->argument('backup');
        
        if (!$backupFile) {
            $this->info('📦 Available Backups:');
            $this->newLine();
            
            $choices = [];
            foreach ($backups as $index => $backup) {
                $filename = basename($backup);
                $size = $this->formatBytes(File::size($backup));
                $date = date('Y-m-d H:i:s', File::lastModified($backup));
                
                $this->line(($index + 1) . ". {$filename} ({$size}) - {$date}");
                $choices[] = $filename;
            }
            
            $this->newLine();
            $selection = $this->choice('Select backup file to restore', $choices);
            $backupFile = $selection;
        }

        $backupPath = $backupDir . '\\' . $backupFile;
        
        if (!File::exists($backupPath)) {
            $this->error("❌ Backup file not found: {$backupFile}");
            return 1;
        }

        // Warning
        $this->newLine();
        $this->error('⚠️  WARNING: This will replace your current database!');
        $this->warn('All current data will be lost and replaced with the backup.');
        $this->newLine();
        
        if (!$this->confirm('Are you sure you want to restore from this backup?', false)) {
            $this->info('Restore cancelled.');
            return 0;
        }

        // Create backup of current database before restoring
        $this->info('💾 Creating backup of current database first...');
        $this->call('db:backup', ['--name' => 'before_restore']);
        $this->newLine();

        // Build mysql restore command
        $mysqlPath = 'C:\\xampp\\mysql\\bin\\mysql.exe'; // XAMPP default path
        
        if (!file_exists($mysqlPath)) {
            $this->error('❌ mysql not found at: ' . $mysqlPath);
            $this->warn('� Please ensure XAMPP is installed or update the path in RestoreDatabase.php');
            return 1;
        }

        // Build command
        $command = "\"{$mysqlPath}\" -h{$dbHost} -P{$dbPort} -u{$dbUser}";
        if (!empty($dbPassword)) {
            $command .= " -p{$dbPassword}";
        }
        $command .= " {$dbName} < \"{$backupPath}\"";

        $this->info("📥 Restoring database: {$dbName}");
        
        // Restore the backup
        try {
            exec($command, $output, $returnCode);
            
            if ($returnCode !== 0) {
                $this->error('❌ Restore failed. Please check your database credentials.');
                $this->warn('💡 Alternative: Use phpMyAdmin to import the .sql file');
                return 1;
            }
            
            $this->newLine();
            $this->info('✅ Database restored successfully!');
            $this->newLine();
            $this->table(
                ['Detail', 'Value'],
                [
                    ['Restored From', $backupFile],
                    ['Database', $dbName],
                    ['Restored At', date('F j, Y g:i A')],
                ]
            );
            
            $this->newLine();
            $this->info('🎉 Database has been restored from backup!');
            $this->info('💡 A backup of your previous database was saved to storage/backups/');
            $this->newLine();
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Restore failed: ' . $e->getMessage());
            $this->warn('💡 Alternative: Use phpMyAdmin to import the .sql file manually');
            return 1;
        }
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
