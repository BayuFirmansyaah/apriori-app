<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pipeline_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();

            // Log level: debug, info, warning, error, critical
            $table->string('level', 20)->default('info');

            // Pipeline step: read_file, normalize, clean, apriori, report, system
            $table->string('step', 50)->nullable();

            // Human-readable message
            $table->text('message');

            // Structured metadata (timing, data stats, code snippets, etc.)
            $table->json('context')->nullable();

            // Duration of this specific operation in milliseconds
            $table->float('duration_ms')->nullable();

            // Memory usage at this point (in MB)
            $table->float('memory_mb')->nullable();

            // Timestamp with high precision
            $table->timestamp('logged_at', 6)->useCurrent();

            $table->timestamps();

            // Indexes for fast querying
            $table->index(['activity_id', 'logged_at']);
            $table->index(['activity_id', 'level']);
            $table->index(['activity_id', 'step']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pipeline_logs');
    }
};
