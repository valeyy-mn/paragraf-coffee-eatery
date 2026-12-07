<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->enum('menu_type', ['food', 'drink'])->default('drink')->after('category_id');
            $table->boolean('is_bestseller')->default(false)->after('is_available');
            $table->index(['menu_type', 'is_bestseller']);
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropIndex(['menu_type', 'is_bestseller']);
            $table->dropColumn(['menu_type', 'is_bestseller']);
        });
    }
};
