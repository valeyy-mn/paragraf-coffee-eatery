
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('table_id')
                  ->nullable()
                  ->constrained('cafe_tables')
                  ->restrictOnDelete();

            $table->foreignId('cashier_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('order_code', 30)->unique();
            $table->string('tracking_token', 100)->unique();

            $table->string('customer_name', 100)->nullable();

            $table->enum('order_type', [
                'dine_in',
                'takeaway'
            ]);

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            $table->enum('order_status', [
                'WAITING_PAYMENT',
                'QUEUED',
                'PROCESSING',
                'COMPLETED',
                'CANCELLED'
            ])->default('WAITING_PAYMENT');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('order_status');
            $table->index('created_at');
            $table->index(['table_id', 'order_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
