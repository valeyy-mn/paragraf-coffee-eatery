
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_whatsapp', 25)
                ->nullable()
                ->after('customer_name');

            $table->string('checkout_token', 64)
                ->nullable()
                ->unique()
                ->after('tracking_token');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_path')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->after('paid_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->text('rejection_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn([
                'proof_path',
                'verified_at',
                'rejection_reason',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['checkout_token']);
            $table->dropColumn([
                'checkout_token',
                'customer_whatsapp',
            ]);
        });
    }
};
