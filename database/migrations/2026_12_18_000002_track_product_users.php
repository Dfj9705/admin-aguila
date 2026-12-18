<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Accessories and sales already have both foreign keys.
    private const TABLES = [
        'weapons', 'ammos', 'weapon_units', 'weapon_movements',
        'weapon_unit_movements', 'ammo_movements', 'accessory_movements',
        'brands', 'brand_models', 'calibers', 'weapon_types',
        'accessory_categories', 'sale_items',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                foreach (['created_by', 'updated_by'] as $column) {
                    $blueprint->foreignId($column)->nullable()->constrained('users')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse(self::TABLES) as $table) {
            foreach (['created_by', 'updated_by'] as $column) {
                Schema::table($table, function (Blueprint $blueprint) use ($column) {
                    if (Schema::getConnection()->getDriverName() === 'sqlite') {
                        $blueprint->dropColumn($column);
                    } else {
                        $blueprint->dropConstrainedForeignId($column);
                    }
                });
            }
        }
    }
};
