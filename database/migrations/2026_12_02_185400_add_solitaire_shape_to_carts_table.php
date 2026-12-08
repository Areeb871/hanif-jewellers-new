<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'solitaire_shape')) {
                $table->string('solitaire_shape', 32)->nullable()->after('diamond_clarity');
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'solitaire_shape')) {
                $table->dropColumn('solitaire_shape');
            }
        });
    }
};
