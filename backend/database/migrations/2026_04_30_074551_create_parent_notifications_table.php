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
        Schema::create('parent_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('parent_phone');
            $table->enum('type', ['present', 'absent', 'late']);
            $table->text('message');
            $table->timestamp('sent_at');
            $table->enum('status', ['sent', 'failed'])->default('sent');
            $table->enum('sent_via', ['sms', 'whatsapp'])->default('sms');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_notifications');
    }
};
