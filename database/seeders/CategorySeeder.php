<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Di-generate dari dump database lokal `paragraf` (tabel `categories`, 25 baris).
 * ID asli dipertahankan supaya relasi foreign key tetap konsisten.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'id' => 1,
                'name' => 'Black Coffe',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:33:28',
                'updated_at' => '2026-11-18 19:33:28',
            ],
            [
                'id' => 2,
                'name' => 'Espresso Based',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:33:43',
                'updated_at' => '2026-11-18 19:34:12',
            ],
            [
                'id' => 3,
                'name' => 'Indonesian Flavour',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:34:31',
                'updated_at' => '2026-11-18 19:34:31',
            ],
            [
                'id' => 4,
                'name' => 'Matcha',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:34:47',
                'updated_at' => '2026-11-18 19:34:47',
            ],
            [
                'id' => 5,
                'name' => 'Coffe Mocktail',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:35:07',
                'updated_at' => '2026-12-08 20:56:18',
            ],
            [
                'id' => 6,
                'name' => 'Original Paragraf',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:35:23',
                'updated_at' => '2026-11-18 19:35:23',
            ],
            [
                'id' => 7,
                'name' => 'Manual Brew',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:35:40',
                'updated_at' => '2026-11-18 19:35:40',
            ],
            [
                'id' => 8,
                'name' => 'Signature Tea Based',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:35:59',
                'updated_at' => '2026-11-18 19:35:59',
            ],
            [
                'id' => 9,
                'name' => 'Fruity Series',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-18 19:36:14',
                'updated_at' => '2026-11-18 19:36:14',
            ],
            [
                'id' => 10,
                'name' => 'Rice Bowl',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-11-26 20:22:00',
                'updated_at' => '2026-11-26 20:22:00',
            ],
            [
                'id' => 11,
                'name' => 'Filter Coffee',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 20:10:22',
                'updated_at' => '2026-12-08 20:10:22',
            ],
            [
                'id' => 12,
                'name' => 'Milk Based',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 21:21:17',
                'updated_at' => '2026-12-08 21:21:17',
            ],
            [
                'id' => 13,
                'name' => 'Artisan Tea',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:46:29',
                'updated_at' => '2026-12-08 23:46:29',
            ],
            [
                'id' => 14,
                'name' => 'Non Milk',
                'category_type' => 'drink',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:46:42',
                'updated_at' => '2026-12-08 23:46:42',
            ],
            [
                'id' => 15,
                'name' => 'Premium Dish',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:47:23',
                'updated_at' => '2026-12-08 23:47:23',
            ],
            [
                'id' => 16,
                'name' => 'Ramen',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:47:34',
                'updated_at' => '2026-12-08 23:47:34',
            ],
            [
                'id' => 17,
                'name' => 'Nashville',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:48:01',
                'updated_at' => '2026-12-08 23:48:01',
            ],
            [
                'id' => 18,
                'name' => 'Fried Rice',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:48:16',
                'updated_at' => '2026-12-08 23:48:16',
            ],
            [
                'id' => 19,
                'name' => 'Bakmie',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:48:30',
                'updated_at' => '2026-12-08 23:48:30',
            ],
            [
                'id' => 20,
                'name' => 'Pasta',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:48:39',
                'updated_at' => '2026-12-08 23:48:39',
            ],
            [
                'id' => 21,
                'name' => 'Teman Ngopi',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:48:54',
                'updated_at' => '2026-12-08 23:48:54',
            ],
            [
                'id' => 22,
                'name' => 'Pastry',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:49:10',
                'updated_at' => '2026-12-08 23:49:10',
            ],
            [
                'id' => 23,
                'name' => 'Toast',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:49:27',
                'updated_at' => '2026-12-08 23:49:27',
            ],
            [
                'id' => 24,
                'name' => 'Dessert',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:49:36',
                'updated_at' => '2026-12-08 23:49:36',
            ],
            [
                'id' => 25,
                'name' => 'Ala Carte',
                'category_type' => 'food',
                'description' => null,
                'is_active' => 1,
                'created_at' => '2026-12-08 23:49:54',
                'updated_at' => '2026-12-08 23:49:54',
            ],
        ];

        Schema::disableForeignKeyConstraints();
        DB::table('categories')->truncate();
        Schema::enableForeignKeyConstraints();

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('categories')->insert($chunk);
        }
    }
}
