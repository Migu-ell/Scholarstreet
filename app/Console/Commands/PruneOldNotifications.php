<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class PruneOldNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:prune {--days=180 : Delete notifications older than this many days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete notifications older than a retention threshold (default 180 days) to control table size';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int)$this->option('days');
        $cutoff = now()->subDays($days);

        $query = Notification::where('created_at', '<', $cutoff);
        $count = (clone $query)->count();

        if ($count === 0) {
            $this->info("No notifications older than {$days} days to prune.");
            return self::SUCCESS;
        }

        $this->warn("About to delete {$count} notifications older than {$cutoff->toDateString()}. This cannot be undone.");
        if (!$this->confirm('Proceed with deletion?')) {
            $this->info('Pruning cancelled.');
            return self::SUCCESS;
        }

        $deleted = $query->delete();
        Log::info('Notifications pruned', ['deleted' => $deleted, 'days' => $days]);
        $this->info("Deleted {$deleted} notifications.");

        return self::SUCCESS;
    }
}
