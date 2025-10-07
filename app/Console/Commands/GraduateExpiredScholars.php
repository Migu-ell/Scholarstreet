<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Scholar;
use Carbon\Carbon;

class GraduateExpiredScholars extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scholars:graduate-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically mark scholars as graduated when their end_date is reached';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for scholars to auto-graduate...');
        
        // Find active scholars whose end_date has passed
        $scholars = Scholar::where('status', 'active')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<=', Carbon::today())
            ->get();
        
        if ($scholars->isEmpty()) {
            $this->info('No scholars to graduate at this time.');
            return 0;
        }
        
        $count = 0;
        foreach ($scholars as $scholar) {
            $scholar->update(['status' => 'graduated']);
            $this->line("✅ Graduated: {$scholar->full_name} (End date: {$scholar->end_date->format('M d, Y')})");
            $count++;
        }
        
        $this->info("\n🎓 Successfully graduated {$count} scholar(s)!");
        
        return 0;
    }
}
