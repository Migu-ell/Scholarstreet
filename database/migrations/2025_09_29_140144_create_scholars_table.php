<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('scholars', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->string('email');
            $table->string('contact_number'); // Changed from 'phone' to match your form
            $table->text('address')->nullable();
            $table->string('course');
            $table->integer('year_level');
            $table->string('scholarship_type');
            $table->decimal('scholarship_amount', 10, 2);
            $table->enum('status', ['active', 'graduated', 'suspended', 'inactive'])->default('active');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('notes')->nullable(); // For admin notes about hard copy documents received
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scholars');
    }
};