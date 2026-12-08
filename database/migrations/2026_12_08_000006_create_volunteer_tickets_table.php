<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteer_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 24)->unique();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('requester_name', 100);
            $table->string('requester_contact', 120)->nullable();
            $table->string('device_info', 100)->nullable();
            $table->string('title', 200);
            $table->text('description');
            $table->string('attachment_path', 255)->nullable();
            $table->string('status', 24)->default('menunggu');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_tickets');
    }
};
