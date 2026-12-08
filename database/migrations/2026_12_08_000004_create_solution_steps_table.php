<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solution_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solution_id')->constrained('solutions')->cascadeOnDelete();
            $table->unsignedSmallInteger('step_number');
            $table->string('step_title', 180);
            $table->text('instruction');
            $table->string('tip_text', 255)->nullable();
            $table->string('illustration_caption', 180)->nullable();
            $table->string('icon_key', 32)->default('doc');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solution_steps');
    }
};
