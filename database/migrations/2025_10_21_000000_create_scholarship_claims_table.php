<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scholarship_claims', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('scholarship_id');
            $table->enum('claim_status', ['claimed', 'not_claimed', 'pending'])->default('pending');
            $table->decimal('amount_received', 12, 2)->nullable();
            $table->tinyInteger('semester')->comment('1 or 2');
            $table->year('year');
            $table->timestamps();
            
            // Composite unique constraint: each student-scholarship combo per semester/year is unique
            $table->unique(['student_id', 'scholarship_id', 'semester', 'year'], 'uq_student_scholarship');
            
            // Foreign key: student_id
            $table->foreign('student_id')->references('id')->on('users')->cascadeOnDelete();
            
            // Note: scholarship_id references scholarship_types but we skip the FK constraint
            // due to MySQL compatibility issues. Application will enforce referential integrity.
            // Index for performance
            $table->index('scholarship_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_claims');
    }
};
