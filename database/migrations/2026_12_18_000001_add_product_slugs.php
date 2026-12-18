<?php

use App\Models\{Accessory, Ammo, Weapon};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([Weapon::class, Ammo::class, Accessory::class] as $model) {
            $table = (new $model)->getTable();
            if (!Schema::hasColumn($table, 'slug')) {
                Schema::table($table, fn (Blueprint $t) => $t->string('slug', 191)->nullable()->unique());
            }

            $relations = match ($model) {
                Weapon::class => ['brand', 'brandModel'],
                Ammo::class => ['brand', 'caliber'],
                default => ['brand'],
            };
            $model::with($relations)->whereNull('slug')->chunkById(200, function ($products) {
                foreach ($products as $product) {
                    $product->getConnection()->table($product->getTable())
                        ->where('id', $product->id)->update(['slug' => $product->newProductSlug()]);
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['weapons', 'ammos', 'accessories'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropUnique(['slug']));
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('slug'));
        }
    }
};
