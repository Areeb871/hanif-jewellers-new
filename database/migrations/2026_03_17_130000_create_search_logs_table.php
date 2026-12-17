<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_logs', function (Blueprint $table) {
            $table->id();
            $table->string('query', 255);
            $table->unsignedInteger('results_count')->default(0);
            $table->boolean('had_results')->default(false);
            $table->boolean('converted')->default(false);
            $table->string('clicked_url', 500)->nullable();
            $table->string('market', 16)->nullable();
            $table->string('locale', 8)->nullable();
            $table->string('source', 32)->default('nav');
            $table->string('session_id', 64)->nullable()->index();
            $table->timestamps();

            $table->index(['query', 'created_at']);
            $table->index(['had_results', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_logs');
    }
};
