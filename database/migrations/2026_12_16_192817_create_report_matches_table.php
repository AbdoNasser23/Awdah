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
        Schema::create('report_matches', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('missing_report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignUuid('found_report_id')->constrained('reports')->cascadeOnDelete();
            $table->decimal('similarity_score', 5, 2);
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending')->index();
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['missing_report_id', 'found_report_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_matches');
    }
};
