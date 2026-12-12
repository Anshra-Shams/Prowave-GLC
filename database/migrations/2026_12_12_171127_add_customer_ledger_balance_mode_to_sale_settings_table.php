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
        Schema::table('sale_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('sale_settings', 'customer_ledger_balance_mode')) {
                $table->string('customer_ledger_balance_mode', 30)->default('invoice_wise')->after('receipt_voucher_mode');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_settings', function (Blueprint $table) {
            if (Schema::hasColumn('sale_settings', 'customer_ledger_balance_mode')) {
                $table->dropColumn('customer_ledger_balance_mode');
            }
        });
    }
};
