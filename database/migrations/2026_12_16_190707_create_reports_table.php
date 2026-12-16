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
        Schema::create('reports', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('type', ['missing', 'found'])->index();

            $table->enum('status', [
                'draft',
                'open',
                'matched',
                'found',
                'closed',
            ])->default('draft')->index();

            $table->string('person_name')->nullable();
            $table->string('national_id', 13)->nullable()->index();
            $table->unsignedTinyInteger('age')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();

            $table->text('description')->nullable();

            $table->string('city', 150)->nullable()->index();
            $table->string('area')->nullable();

            $table->date('last_seen_date')->nullable();

            $table->timestamp('closed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }

};
