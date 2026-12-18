<?php

namespace App\Http\Controllers;

use App\Models\{Weapon, Ammo, Accessory};

class ProductController extends Controller
{
    public function show(string $tipo, string $slug)
    {
        $model = match ($tipo) {
            'armas' => Weapon::class,
            'municiones' => Ammo::class,
            'accesorios' => Accessory::class,
        };
        $legacy = ctype_digit($slug);
        $product = $model::published()->where($legacy ? 'id' : 'slug', $slug)->firstOrFail();
        $canonical = route('detalle', [$tipo, $product->slug]);
        if ($legacy) {
            return redirect()->to($canonical, 301);
        }

        $image = array_values($product->images ?: [])[0] ?? null;

        return view('site.page', [
            'tipo' => $tipo,
            'id' => $product->id,
            'title' => $product->productName(),
            'canonical' => $canonical,
            'previewPrice' => $product->productPrice(),
            'previewImage' => $image ? asset('storage/'.$image) : asset('site/logo.png'),
        ]);
    }
}
