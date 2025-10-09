<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SetupAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '[DISABLED] Use Account Settings page in web interface instead';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->error('╔══════════════════════════════════════════════════════╗');
        $this->error('║   This command has been disabled for security        ║');
        $this->error('╚══════════════════════════════════════════════════════╝');
        $this->newLine();
        
        $this->warn('⚠️  For security consistency, admin account management');
        $this->warn('    must be done through the web interface.');
        $this->newLine();
        
        $this->info('📝 To update admin credentials:');
        $this->info('   1. Login to ScholarStreet');
        $this->info('   2. Go to Account Settings');
        $this->info('   3. Update email, username, password, or phone');
        $this->newLine();
        
        $this->info('🔑 Forgot password? Contact system administrator.');
        $this->info('   (Developer can manually reset in database if needed)');
        $this->newLine();
        
        return 1;
    }
}
