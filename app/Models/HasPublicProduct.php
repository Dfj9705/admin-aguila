<?php

namespace App\Models;

use Illuminate\Support\Str;

trait HasPublicProduct
{
    public static function bootHasPublicProduct(): void
    {
        static::creating(function ($product) {
            $product->slug = $product->newProductSlug();
        });
    }

    public function scopePublished($query)
    {
        return $this instanceof Weapon
            ? $query->where('status', 'ACTIVE')
            : $query->where('is_active', true);
    }

    public function productName(): string
    {
        $suffix = match (true) {
            $this instanceof Weapon => $this->brandModel?->name,
            $this instanceof Ammo => $this->name.' '.$this->caliber?->name,
            default => $this->name,
        };

        return Str::squish($this->brand?->name.' '.$suffix) ?: 'Producto';
    }

    public function productPrice(): string
    {
        $amount = match (true) {
            $this instanceof Weapon => $this->price,
            $this instanceof Ammo => $this->price_per_box,
            default => $this->unit_price,
        };

        return is_numeric($amount) ? 'Q '.number_format($amount, 2) : 'Consultar precio';
    }

    public function newProductSlug(): string
    {
        $base = rtrim(substr(Str::slug($this->productName()), 0, 160), '-');
        if ($base === '' || ctype_digit($base)) {
            $base = trim('producto-'.$base, '-');
        }
        $slug = $base;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.bin2hex(random_bytes(4));
        }

        return $slug;
    }
}
