<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mejas', function (Blueprint $table) {
            $table->unsignedInteger('grid_x')->nullable()->after('status');
            $table->unsignedInteger('grid_y')->nullable()->after('grid_x');
            // $table->unique(['grid_x', 'grid_y']);
        });
    }

    public function down(): void
    {
        Schema::table('mejas', function (Blueprint $table) {
            // $table->dropUnique(['grid_x', 'grid_y']);
            $table->dropColumn(['grid_x', 'grid_y']);
        });
    }
};


