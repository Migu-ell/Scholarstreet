<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['email', 'sms', 'both']);
            $table->string('subject');
            $table->text('message');
            $table->json('recipients');
            $table->enum('status', ['draft', 'queued', 'sending', 'sent', 'failed'])->default('draft');
            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable(); // Why notifications failed
            $table->integer('success_count')->default(0); // How many were sent successfully
            $table->integer('failed_count')->default(0); // How many failed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};