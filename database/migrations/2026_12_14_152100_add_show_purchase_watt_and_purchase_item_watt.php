<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sale_settings') && !Schema::hasColumn('sale_settings', 'show_purchase_watt')) {
            Schema::table('sale_settings', function (Blueprint $table) {
                $table->boolean('show_purchase_watt')->default(false)->after('show_watt');
            });
        }

        if (Schema::hasTable('purchase_items') && !Schema::hasColumn('purchase_items', 'watt')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->decimal('watt', 10, 2)->nullable()->default(0)->after('qty');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sale_settings') && Schema::hasColumn('sale_settings', 'show_purchase_watt')) {
            Schema::table('sale_settings', function (Blueprint $table) {
                $table->dropColumn('show_purchase_watt');
            });
        }

        if (Schema::hasTable('purchase_items') && Schema::hasColumn('purchase_items', 'watt')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->dropColumn('watt');
            });
        }
    }
};
