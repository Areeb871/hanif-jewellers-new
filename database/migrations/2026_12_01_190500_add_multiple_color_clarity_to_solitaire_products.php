<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solitaire_products', function (Blueprint $table) {
            if (!Schema::hasColumn('solitaire_products', 'diamond_colors')) {
                $table->json('diamond_colors')->nullable()->after('diamond_clarity');
            }
            if (!Schema::hasColumn('solitaire_products', 'diamond_clarities')) {
                $table->json('diamond_clarities')->nullable()->after('diamond_colors');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solitaire_products', function (Blueprint $table) {
            if (Schema::hasColumn('solitaire_products', 'diamond_clarities')) {
                $table->dropColumn('diamond_clarities');
            }
            if (Schema::hasColumn('solitaire_products', 'diamond_colors')) {
                $table->dropColumn('diamond_colors');
            }
        });
    }
};
