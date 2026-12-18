<?php

use Illuminate\Support\Facades\Route;

foreach (['/' => 'Inicio', 'productos' => 'Productos', 'contacto' => 'Contacto',
    'quienes-somos' => 'Quiénes somos', 'mision-vision' => 'Misión y visión'] as $path => $title) {
    Route::view($path, 'site.page', compact('title'))->name($path === '/' ? 'inicio' : $path);
}

Route::get('/productos/{tipo}', fn (string $tipo) => view('site.page', [
    'title' => ucfirst($tipo), 'tipo' => $tipo,
]))->whereIn('tipo', ['armas', 'municiones', 'accesorios'])->name('catalogo');

Route::get('/detalle/{tipo}/{id}', fn (string $tipo, int $id) => view('site.page', [
    'title' => 'Detalle · '.ucfirst($tipo), 'tipo' => $tipo, 'id' => $id,
]))->whereIn('tipo', ['armas', 'municiones', 'accesorios'])->where('id', '[1-9][0-9]{0,9}')->name('detalle');
