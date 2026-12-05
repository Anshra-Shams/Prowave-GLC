<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sale_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('sale_settings', 'show_today_all_buttons')) {
                $table->boolean('show_today_all_buttons')->default(true)->after('show_delivery_remaining_qty');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sale_settings', function (Blueprint $table) {
            if (Schema::hasColumn('sale_settings', 'show_today_all_buttons')) {
                $table->dropColumn('show_today_all_buttons');
            }
        });
    }
};
