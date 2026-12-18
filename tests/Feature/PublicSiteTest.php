<?php

namespace Tests\Feature;

use App\Livewire\{Catalog, Contact};
use Illuminate\Support\Facades\{DB, Http, Mail};
use Livewire\Livewire;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => str_repeat('a', 32), 'database.default' => 'demo',
            'database.connections.demo' => ['driver' => 'sqlite', 'database' => ':memory:']]);
    }

    public function test_panel_access_and_public_assets(): void
    {
        $panel = \Filament\Facades\Filament::getPanel('admin');
        $user = new \App\Models\User(['email' => 'Admin@example.org']);
        config(['site.admin_emails' => []]);
        $this->assertFalse($user->canAccessPanel($panel));
        config(['site.admin_emails' => ['admin@example.org']]);
        $this->assertTrue($user->canAccessPanel($panel));
        $user->email = 'other@example.org';
        $this->assertFalse($user->canAccessPanel($panel));
        $this->get('/admin/login')->assertOk()->assertSee('/site/logo.png', false);
        $this->get('/')->assertOk()->assertSee('/site/bootstrap.min.css', false);
        foreach (['logo.png', 'bootstrap.min.css'] as $asset) {
            $this->assertGreaterThan(0, filesize(public_path('site/'.$asset)));
        }
    }

    public function test_routes(): void
    {
        foreach (['/', '/productos', '/contacto', '/quienes-somos', '/mision-vision', '/admin/login'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/')->assertSee('https://www.tiktok.com/@aguilacomandos', false)
            ->assertSee('aria-label="TikTok"', false)->assertSee('network-icon');
        $this->get('/productos/foo')->assertNotFound();
    }

    public function test_products(): void
    {
        foreach (['brands','brand_models','calibers','weapon_types','accessory_categories'] as $table) {
            DB::statement("CREATE TABLE $table (id integer, name text, brand_id integer)");
            DB::table($table)->insert(['id'=>1,'name'=>'Ejemplo','brand_id'=>1]);
        }
        DB::statement('CREATE TABLE weapon_units (weapon_id integer, status text)');
        DB::statement('CREATE TABLE ammo_movements (ammo_id integer, type text, boxes integer, rounds integer)');
        DB::statement('CREATE TABLE accessory_movements (accessory_id integer, type text, quantity integer)');
        DB::statement("INSERT INTO weapon_units VALUES (1,'IN_STOCK')");
        DB::statement("INSERT INTO ammo_movements VALUES (1,'IN',1,0)");
        DB::statement("INSERT INTO accessory_movements VALUES (1,'in',1)");
        foreach (['armas'=>'weapons','municiones'=>'ammos','accesorios'=>'accessories'] as $tipo=>$table) {
            DB::statement("CREATE TABLE $table (id integer, brand_id integer, brand_model_id integer, caliber_id integer, weapon_type_id integer, category_id integer, compatible_brand_model_id integer, status text, is_active integer, images text)");
            DB::statement("INSERT INTO $table VALUES (1,1,1,1,1,1,1,'ACTIVE',1,'[\"demo.png\"]'),(2,1,1,1,1,1,1,'INACTIVE',0,null)");
            foreach (['price','price_per_box','unit_price'] as $column) {
                DB::statement("ALTER TABLE $table ADD COLUMN $column INTEGER DEFAULT 1250");
            }
        }
        $migration = require database_path('migrations/2026_12_18_000001_add_product_slugs.php');
        $migration->up();
        foreach (['armas'=>'weapons','municiones'=>'ammos','accesorios'=>'accessories'] as $tipo=>$table) {
            $slug = DB::table($table)->where('id', 1)->value('slug');
            $inactive = DB::table($table)->where('id', 2)->value('slug');
            $this->assertSame($tipo === 'accesorios' ? 'ejemplo' : 'ejemplo-ejemplo', $slug);
            $this->assertNotSame($slug, $inactive);
            $this->get("/detalle/$tipo/$inactive")->assertNotFound();
            $this->get("/productos/$tipo")->assertOk()->assertSee('Disponible')->assertDontSee('Copiar enlace');
            $url = url("/detalle/$tipo/$slug");
            $this->get("/detalle/$tipo/1")->assertStatus(301)->assertRedirect($url);
            $this->get($url)->assertOk()->assertSee('demo.png')
                ->assertSee('property="og:title" content="Ejemplo', false)
                ->assertSee('Q 1,250.00', false)
                ->assertSee('property="og:description" content="Precio: Q 1,250.00', false)
                ->assertSee('property="og:image" content="'.asset('storage/demo.png').'"', false)
                ->assertSee('property="og:url" content="'.$url.'"', false)
                ->assertSee('Copiar enlace')->assertSee('Compartir')->assertSee('value="'.$url.'"', false);
            $this->get("/detalle/$tipo/2")->assertNotFound();
            if ($tipo === 'armas') {
                foreach (['color', 'color_text', 'magazine_capacity', 'barrel_length_mm'] as $column) {
                    DB::statement("ALTER TABLE weapons ADD COLUMN $column TEXT");
                }
                DB::table('weapons')->where('id', 1)->update([
                    'color' => '#242424', 'color_text' => 'Negro',
                    'magazine_capacity' => 12, 'barrel_length_mm' => 100,
                ]);
                foreach (['/productos/armas', $url] as $path) {
                    $this->get($path)->assertOk()->assertSee('background-color: #242424')
                        ->assertSee('Negro')->assertSee('Cargador: 12 cartuchos')->assertSee('Cañón: 100 mm');
                }
            }
            $group = match ($tipo) {
                'armas' => 'weapon_type_id',
                'municiones' => 'caliber_id',
                'accesorios' => 'category_id',
            };
            Livewire::test(Catalog::class, compact('tipo'))
                ->assertSet("filters.$group", [])
                ->set("filters.$group", ['1'])->assertHasNoErrors()->assertSee('Disponible')
                ->set("filters.$group", ['1', '2'])->assertSee('Disponible')
                ->set("filters.$group", ['2'])->assertSee('No hay productos')
                ->set("filters.$group", [])->assertSee('Disponible')
                ->set('filters.brand_id', ['2'])->assertSee('No hay productos')
                ->call('clear')->assertSet('filters.brand_id', [])->assertSet("filters.$group", [])
                ->set("filters.$group", ['1'])->assertHasNoErrors()->assertSee('Disponible');
        }
        $weapon = new \App\Models\Weapon(['brand_id'=>1, 'brand_model_id'=>1]);
        $weapon->timestamps = false;
        $weapon->id = 3;
        $weapon->save();
        $this->assertStringStartsWith('ejemplo-ejemplo-', $weapon->slug);
        $migration->down();
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasColumn('weapons', 'slug'));
    }

    public function test_contact(): void
    {
        config(['site.key'=>'test','site.secret'=>'secret','site.recipient'=>'test@example.org']);
        Http::fake(['*'=>Http::response(['success'=>true])]);
        Mail::shouldReceive('raw')->once();
        Livewire::test(Contact::class)->call('send')->assertHasErrors(['email'])
            ->set('name','Demo')->set('email','demo@example.org')->set('subject','Hola')
            ->set('message','Prueba')->call('send')->assertHasErrors(['form'])
            ->call('send','test')->assertHasNoErrors()->assertSee('Mensaje enviado');
    }
}
