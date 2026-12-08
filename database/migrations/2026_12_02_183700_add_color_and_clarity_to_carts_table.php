<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'diamond_color')) {
                $table->string('diamond_color', 32)->nullable()->after('diamond_carat');
            }

            if (!Schema::hasColumn('carts', 'diamond_clarity')) {
                $table->string('diamond_clarity', 32)->nullable()->after('diamond_color');
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'diamond_clarity')) {
                $table->dropColumn('diamond_clarity');
            }

            if (Schema::hasColumn('carts', 'diamond_color')) {
                $table->dropColumn('diamond_color');
            }
        });
    }
};
