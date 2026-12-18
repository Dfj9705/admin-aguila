<?php

use Illuminate\Support\Facades\Route;

foreach (['/' => 'Inicio', 'productos' => 'Productos', 'contacto' => 'Contacto',
    'quienes-somos' => 'Quiénes somos', 'mision-vision' => 'Misión y visión'] as $path => $title) {
    Route::view($path, 'site.page', compact('title'))->name($path === '/' ? 'inicio' : $path);
}

Route::get('/productos/{tipo}', fn (string $tipo) => view('site.page', [
    'title' => ucfirst($tipo), 'tipo' => $tipo,
]))->whereIn('tipo', ['armas', 'municiones', 'accesorios'])->name('catalogo');

Route::get('/detalle/{tipo}/{slug}', [\App\Http\Controllers\ProductController::class, 'show'])
    ->whereIn('tipo', ['armas', 'municiones', 'accesorios'])
    ->where('slug', '[a-z0-9-]{1,191}')->name('detalle');
