<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cafe_tables', function (Blueprint $table) {
            $table->string('occupancy_status', 30)
                ->default('AVAILABLE')
                ->after('status');
        });

        DB::table('cafe_tables')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('orders')
                    ->whereColumn('orders.table_id', 'cafe_tables.id')
                    ->whereIn('orders.order_status', ['WAITING_PAYMENT', 'QUEUED', 'PROCESSING']);
            })
            ->update(['occupancy_status' => 'OCCUPIED']);
    }

    public function down(): void
    {
        Schema::table('cafe_tables', function (Blueprint $table) {
            $table->dropColumn('occupancy_status');
        });
    }
};
