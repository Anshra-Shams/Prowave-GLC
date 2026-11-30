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
        if (Schema::hasTable('sale_settings')) {
            Schema::table('sale_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('sale_settings', 'invoice_price_rate_format')) {
                    $table->string('invoice_price_rate_format')->default('both')->after('invoice_pcs_format');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sale_settings')) {
            Schema::table('sale_settings', function (Blueprint $table) {
                if (Schema::hasColumn('sale_settings', 'invoice_price_rate_format')) {
                    $table->dropColumn('invoice_price_rate_format');
                }
            });
        }
    }
};
