<?php

namespace App\Livewire;

use App\Models\{Weapon, Ammo, Accessory};
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Catalog extends Component
{
    use WithPagination;

    private const TYPES = [
        'armas' => [Weapon::class, [
            'brand_id' => ['brand', 'Marca'],
            'brand_model_id' => ['brandModel', 'Modelo'],
            'caliber_id' => ['caliber', 'Calibre'],
            'weapon_type_id' => ['type', 'Tipo'],
        ]],
        'municiones' => [Ammo::class, [
            'brand_id' => ['brand', 'Marca'],
            'caliber_id' => ['caliber', 'Calibre'],
        ]],
        'accesorios' => [Accessory::class, [
            'brand_id' => ['brand', 'Marca'],
            'category_id' => ['category', 'Categoría'],
            'compatible_brand_model_id' => ['compatibleBrandModel', 'Modelo compatible'],
        ]],
    ];

    #[Locked]
    public string $tipo;

    #[Locked]
    public ?int $id = null;

    public array $filters = [];
    public int $photo = 0;

    public function updatedFilters(): void
    {
        $this->resetPage();
    }

    public function clear(): void
    {
        $this->reset('filters');
        $this->resetPage();
    }

    public function render()
    {
        [$model, $fields] = self::TYPES[$this->tipo];
        $active = $model === Weapon::class
            ? Weapon::where('status', 'ACTIVE')
            : $model::where('is_active', true);

        $options = [];
        $query = (clone $active)->with(array_column($fields, 0));
        if ($model === Accessory::class) {
            $query->with('compatibleBrandModel.brand');
        }
        if ($this->id === null) {
            $this->validate(['filters.*' => 'array', 'filters.*.*' => 'integer']);
            foreach ($fields as $key => [$relation, $label]) {
                $related = (new $model)->$relation()->getRelated();
                $choices = $related->whereIn('id', (clone $active)->select($key))->orderBy('name');
                if ($relation === 'compatibleBrandModel') {
                    $choices->with('brand');
                }
                $options[$key] = [$label, $choices->get()];
                if (!empty($this->filters[$key])) {
                    $query->whereIn($key, $this->filters[$key]);
                }
            }
        }

        if ($model === Weapon::class) {
            $query->withCount(['units as available' => fn ($q) => $q->where('status', 'IN_STOCK')]);
        } else {
            foreach (['in', 'out'] as $direction) {
                foreach ($model === Ammo::class ? ['boxes'] : ['quantity'] as $column) {
                    $type = $model === Ammo::class ? strtoupper($direction) : $direction;
                    $query->withSum(["movements as {$direction}_{$column}" => fn ($q) => $q->where('type', $type)], $column);
                }
            }
        }
        $items = $this->id === null ? $query->orderByDesc('id')->paginate(12) : [$query->find($this->id) ?? abort(404)];

        return view('livewire.catalog', compact('items', 'options'));
    }
}
