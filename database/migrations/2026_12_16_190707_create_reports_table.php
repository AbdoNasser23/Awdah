<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20)->nullable()->unique();
            $table->enum('type', ['missing', 'found']);
            $table->enum('status', ['draft', 'published', 'found'])->default('draft');
            $table->string('person_name')->nullable();
            $table->string('short_name', 50)->nullable();
            $table->unsignedTinyInteger('age')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->text('description')->nullable();
            $table->string('relation', 50)->nullable();
            $table->string('governorate', 100)->nullable();
            $table->string('area')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->string('handover_location')->nullable();
            $table->string('search_text', 500)->nullable();
            $table->timestamp('ai_indexed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamp('last_reminder_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'type', 'published_at']);
            $table->index(['governorate', 'area']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
