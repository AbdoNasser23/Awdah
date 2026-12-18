<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_matches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('missing_report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignUuid('found_report_id')->constrained('reports')->cascadeOnDelete();
            $table->decimal('similarity_score', 5, 2);
            $table->enum('status', ['pending', 'confirmed', 'rejected', 'closed_by_other'])->default('pending');
            $table->timestamp('notified_at')->nullable();   // when the notification was sent
            $table->timestamp('seen_at')->nullable();       // null = new match
            $table->timestamp('reminded_at')->nullable();   // 2-day reminder, sent once
            $table->timestamp('responded_at')->nullable();  // confirm or reject
            $table->timestamps();
            $table->unique(['missing_report_id', 'found_report_id']);
            $table->index('found_report_id');
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_matches');
    }
};
