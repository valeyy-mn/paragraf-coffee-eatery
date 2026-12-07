<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashier_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->decimal('opening_cash', 12, 2);
            $table->timestamp('opened_at');
            $table->decimal('closing_cash', 12, 2)->nullable();
            $table->decimal('expected_cash', 12, 2)->nullable();
            $table->decimal('cash_difference', 12, 2)->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->enum('status', ['OPEN', 'CLOSED'])->default('OPEN');
            $table->text('opening_notes')->nullable();
            $table->text('closing_notes')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
            $table->index('opened_at');
        });

        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cashier_session_id')->constrained('cashier_sessions')->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['IN', 'OUT']);
            $table->string('category', 80);
            $table->string('description', 150);
            $table->decimal('amount', 12, 2);
            $table->enum('payment_type', ['CASH', 'NON_CASH'])->default('CASH');
            $table->string('proof_path')->nullable();
            $table->timestamps();
            $table->index(['cashier_session_id', 'type']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('cashier_session_id')
                ->nullable()
                ->after('verified_by')
                ->constrained('cashier_sessions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cashier_session_id');
        });
        Schema::dropIfExists('cash_transactions');
        Schema::dropIfExists('cashier_sessions');
    }
};
