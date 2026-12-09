<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sales') && !Schema::hasColumn('sales', 'is_printed')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->boolean('is_printed')->default(false);
            });
        }

        if (Schema::hasTable('sale_settings') && !Schema::hasColumn('sale_settings', 'show_print_column')) {
            Schema::table('sale_settings', function (Blueprint $table) {
                $table->boolean('show_print_column')->default(true);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sales') && Schema::hasColumn('sales', 'is_printed')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->dropColumn('is_printed');
            });
        }

        if (Schema::hasTable('sale_settings') && Schema::hasColumn('sale_settings', 'show_print_column')) {
            Schema::table('sale_settings', function (Blueprint $table) {
                $table->dropColumn('show_print_column');
            });
        }
    }
};
