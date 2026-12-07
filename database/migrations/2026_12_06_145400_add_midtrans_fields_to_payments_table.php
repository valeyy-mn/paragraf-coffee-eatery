
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_snap_token', 1000)
                ->nullable()
                ->after('proof_path');

            $table->string('midtrans_transaction_id', 100)
                ->nullable()
                ->after('midtrans_snap_token');

            $table->string('midtrans_transaction_status', 50)
                ->nullable()
                ->after('midtrans_transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'midtrans_snap_token',
                'midtrans_transaction_id',
                'midtrans_transaction_status',
            ]);
        });
    }
};
