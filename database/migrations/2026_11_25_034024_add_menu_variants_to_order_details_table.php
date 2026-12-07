
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->string('cup_size', 20)->nullable()->after('menu_name');
            $table->string('milk_type', 30)->nullable()->after('cup_size');
            $table->boolean('extra_espresso')->default(false)->after('milk_type');
        });
    }

    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn([
                'cup_size',
                'milk_type',
                'extra_espresso',
            ]);
        });
    }
};
