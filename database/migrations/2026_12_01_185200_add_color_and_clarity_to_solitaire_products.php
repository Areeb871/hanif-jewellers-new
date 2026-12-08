<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solitaire_products', function (Blueprint $table) {
            if (!Schema::hasColumn('solitaire_products', 'diamond_color')) {
                $table->string('diamond_color', 8)->nullable()->after('shape');
            }
            if (!Schema::hasColumn('solitaire_products', 'diamond_clarity')) {
                $table->string('diamond_clarity', 8)->nullable()->after('diamond_color');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solitaire_products', function (Blueprint $table) {
            if (Schema::hasColumn('solitaire_products', 'diamond_clarity')) {
                $table->dropColumn('diamond_clarity');
            }
            if (Schema::hasColumn('solitaire_products', 'diamond_color')) {
                $table->dropColumn('diamond_color');
            }
        });
    }
};
