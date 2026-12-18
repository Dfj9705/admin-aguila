<?php

namespace Tests\Feature;

use App\Models\{Accessory, AccessoryCategory, AccessoryMovement, Ammo, AmmoMovement, Brand, BrandModel, Caliber, Sale, SaleItem, User, Weapon, WeaponMovement, WeaponType, WeaponUnit, WeaponUnitMovement};
use Illuminate\Support\Facades\{DB, Schema};
use Tests\TestCase;

class ProductAuditTest extends TestCase
{
    public function test_creator_and_last_editor_across_inventory(): void
    {
        config(['database.default'=>'audit', 'database.connections.audit'=>[
            'driver'=>'sqlite', 'database'=>':memory:', 'foreign_key_constraints'=>true,
        ]]);
        DB::statement('CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT)');
        DB::statement("INSERT INTO users VALUES (1,'Ana'), (2,'Luis')");
        $models = [
            Brand::class, BrandModel::class, Caliber::class, AccessoryCategory::class, WeaponType::class,
            Weapon::class, Ammo::class, Accessory::class, WeaponUnit::class, Sale::class, SaleItem::class,
            WeaponMovement::class, AmmoMovement::class, AccessoryMovement::class, WeaponUnitMovement::class,
        ];
        foreach ($models as $model) {
            $table = (new $model)->getTable();
            $existing = in_array($table, ['accessories','sales']) ? ', created_by INTEGER, updated_by INTEGER' : '';
            DB::statement("CREATE TABLE $table (id INTEGER PRIMARY KEY, name TEXT, slug TEXT, created_at TEXT, updated_at TEXT $existing)");
        }
        DB::table('brands')->insert(['name'=>'Anterior']);
        $migration = require database_path('migrations/2026_12_18_000002_track_product_users.php');
        $migration->up();
        $this->actingAs(User::findOrFail(2));
        $old = Brand::firstOrFail();
        $old->update(['name'=>'Anterior editado']);
        $this->assertNull($old->fresh()->created_by);
        $this->assertEquals(2, $old->fresh()->updated_by);

        foreach ($models as $model) {
            $this->actingAs(User::findOrFail(1));
            $row = new $model;
            $row->name = 'Inicial';
            $row->save();
            $this->assertEquals(1, $row->fresh()->updated_by);
            $this->assertNotNull($row->created_at);
            $this->travel(2)->seconds();
            $this->actingAs(User::findOrFail(2));
            $row->name = 'Cambio';
            $row->save();
            $row->refresh();
            $this->assertSame('Ana', $row->createdBy->name);
            $this->assertSame('Luis', $row->updatedBy->name);
            $this->assertTrue($row->updated_at->gt($row->created_at));
        }
        $migration->down();
        $this->assertFalse(Schema::hasColumn('weapons', 'created_by'));
        $this->assertTrue(Schema::hasColumn('accessories', 'created_by'));
        $this->assertTrue(Schema::hasColumn('sales', 'updated_by'));
    }
}
