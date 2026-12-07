<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cashier_sessions', function (Blueprint $table) {
            $table->decimal('closing_qris_actual', 12, 2)->nullable()->after('closing_cash');
            $table->decimal('closing_edc_actual', 12, 2)->nullable()->after('closing_qris_actual');
            $table->decimal('qris_difference', 12, 2)->nullable()->after('cash_difference');
            $table->decimal('edc_difference', 12, 2)->nullable()->after('qris_difference');
        });
    }

    public function down(): void
    {
        Schema::table('cashier_sessions', function (Blueprint $table) {
            $table->dropColumn([
                'closing_qris_actual', 'closing_edc_actual',
                'qris_difference', 'edc_difference',
            ]);
        });
    }
};
