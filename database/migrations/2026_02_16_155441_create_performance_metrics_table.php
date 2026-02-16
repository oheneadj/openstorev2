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
        Schema::create('performance_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'request' or 'query'
            $table->string('endpoint')->nullable(); // URL or SQL snippet
            $table->string('method')->nullable(); // GET, POST, etc.
            $table->float('duration_ms');
            $table->json('context')->nullable(); // User ID, payload, etc.
            $table->timestamp('created_at')->useCurrent();
            
            $table->index(['type', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_metrics');
    }
};
