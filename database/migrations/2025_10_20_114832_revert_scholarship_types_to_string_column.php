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
        // Step 1: Copy scholarship type names from relationship to string column
        Schema::table('scholars', function (Blueprint $table) {
            $table->string('scholarship_type')->nullable()->after('year_level');
        });

        // Step 2: Backfill scholarship_type with names from scholarship_types table
        $scholars = DB::table('scholars')
            ->whereNotNull('scholarship_type_id')
            ->get();

        foreach ($scholars as $scholar) {
            $typeName = DB::table('scholarship_types')
                ->where('id', $scholar->scholarship_type_id)
                ->value('name');

            if ($typeName) {
                DB::table('scholars')
                    ->where('id', $scholar->id)
                    ->update(['scholarship_type' => $typeName]);
            }
        }

        // Step 3: Drop foreign key and scholarship_type_id column
        Schema::table('scholars', function (Blueprint $table) {
            $table->dropForeign(['scholarship_type_id']);
            $table->dropColumn('scholarship_type_id');
        });

        // Step 4: Drop scholarship_types table
        Schema::dropIfExists('scholarship_types');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate scholarship_types table
        Schema::create('scholarship_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Add scholarship_type_id column back
        Schema::table('scholars', function (Blueprint $table) {
            $table->foreignId('scholarship_type_id')->nullable()->after('year_level')->constrained('scholarship_types')->nullOnDelete();
        });

        // Drop scholarship_type string column
        Schema::table('scholars', function (Blueprint $table) {
            $table->dropColumn('scholarship_type');
        });
    }
};
