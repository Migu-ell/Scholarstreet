<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('scholarship_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('scholars', function (Blueprint $table) {
            $table->foreignId('scholarship_type_id')->nullable()->after('scholarship_amount')->constrained('scholarship_types')->nullOnDelete();
        });

        // Backfill: create types from existing distinct scholarship_type text values
        if (Schema::hasTable('scholars')) {
            $distinct = DB::table('scholars')
                ->select('scholarship_type')
                ->whereNotNull('scholarship_type')
                ->distinct()
                ->pluck('scholarship_type');

            $map = [];
            foreach ($distinct as $name) {
                if (!trim($name)) continue;
                $id = DB::table('scholarship_types')->insertGetId([
                    'name' => $name,
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $map[$name] = $id;
            }

            $scholars = DB::table('scholars')->select('id','scholarship_type')->get();
            foreach ($scholars as $row) {
                $type = $row->scholarship_type;
                if ($type && isset($map[$type])) {
                    DB::table('scholars')->where('id',$row->id)->update([
                        'scholarship_type_id' => $map[$type]
                    ]);
                }
            }
        }

        // Drop old text column now that it's migrated
        Schema::table('scholars', function (Blueprint $table) {
            if (Schema::hasColumn('scholars', 'scholarship_type')) {
                $table->dropColumn('scholarship_type');
            }
        });
    }

    public function down(): void
    {
        // Re-add old column for rollback
        Schema::table('scholars', function (Blueprint $table) {
            if (!Schema::hasColumn('scholars', 'scholarship_type')) {
                $table->string('scholarship_type')->nullable();
            }
            if (Schema::hasColumn('scholars', 'scholarship_type_id')) {
                $table->dropForeign(['scholarship_type_id']);
                $table->dropColumn('scholarship_type_id');
            }
        });
        Schema::dropIfExists('scholarship_types');
    }
};
