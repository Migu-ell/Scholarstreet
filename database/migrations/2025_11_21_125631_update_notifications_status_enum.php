<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // MySQL doesn't allow direct enum modification, so we need to use raw SQL
        DB::statement("ALTER TABLE notifications MODIFY COLUMN status ENUM('draft', 'queued', 'sending', 'sent', 'failed') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to old enum values
        DB::statement("ALTER TABLE notifications MODIFY COLUMN status ENUM('draft', 'sending', 'sent', 'failed') DEFAULT 'draft'");
    }
};
