<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ $id ? url('productos/'.$tipo) : url('productos') }}">← {{ $id ? ucfirst($tipo) : 'Productos' }}</a>
        @unless($id)<span>{{ $items->total() }} resultados</span>@endunless
    </div>
    <div class="row g-4">
        @unless($id)
        <aside class="col-lg-3">
            <div class="panel p-3">
                <div class="d-flex justify-content-between"><strong>Filtros</strong><button class="link" wire:click="clear">Limpiar</button></div>
                @foreach($options as $key => [$label, $choices])
                    @if($choices->isNotEmpty())
                    <details class="mt-3" @if($loop->first) open @endif wire:key="group-{{ $key }}">
                        <summary>{{ $label }}</summary>
                        <div class="choices">
                        @foreach($choices as $choice)
                            <label class="d-block py-1"><input type="checkbox" wire:model.live="filters.{{ $key }}" value="{{ $choice->id }}">
                                {{ $key === 'compatible_brand_model_id' ? $choice->brand?->name : '' }} {{ $choice->name }}
                            </label>
                        @endforeach
                        </div>
                    </details>
                    @endif
                @endforeach
            </div>
        </aside>
        @endunless
        <section class="{{ $id ? 'col-12' : 'col-lg-9' }}" wire:loading.class="opacity-50">
            <div class="row g-3 {{ $id ? '' : 'row-cols-1 row-cols-sm-2 row-cols-xl-3' }}">
            @forelse($items as $item)
                @php
                    $images = array_values($item->images ?: []);
                    $name = trim($item->brand?->name.' '.match($tipo) {
                        'armas' => $item->brandModel?->name,
                        'municiones' => $item->name.' '.$item->caliber?->name,
                        default => $item->name,
                    });
                    $price = match($tipo) {
                        'armas' => $item->price,
                        'municiones' => $item->price_per_box,
                        default => $item->unit_price,
                    };
                    $stock = match($tipo) {
                        'armas' => $item->available,
                        'municiones' => $item->in_boxes - $item->out_boxes,
                        default => $item->in_quantity - $item->out_quantity,
                    };
                    $detail = route('detalle', [$tipo, $item->id]);
                @endphp
                <div class="col" wire:key="product-{{ $item->id }}">
                    <article class="panel h-100 overflow-hidden {{ $id ? 'row g-0' : 'd-flex flex-column' }}">
                        <div x-data @class(['col-lg-6' => $id])>
                            <a href="{{ $id && isset($images[$photo]) ? asset('storage/'.$images[$photo]) : $detail }}"
                               @if($id && $images) x-on:click.prevent="$refs.viewer.showModal()" @endif>
                                <img class="product {{ $id ? 'large' : '' }}" src="{{ isset($images[$photo]) ? asset('storage/'.$images[$photo]) : asset('site/logo.png') }}" alt="{{ $name }}">
                            </a>
                            @if($id && $images)
                                <dialog wire:ignore.self x-ref="viewer" aria-label="Galería" class="panel">
                                    <img style="max-width:83vw;max-height:72vh" src="{{ asset('storage/'.($images[$photo] ?? $images[0])) }}" alt="{{ $name }}">
                                    <div class="d-flex justify-content-between mt-2">
                                        <button class="btn" wire:click="$set('photo', {{ ($photo + count($images) - 1) % count($images) }})" aria-label="Anterior">←</button>
                                        <button class="link" x-on:click="$refs.viewer.close()">Cerrar</button>
                                        <button class="btn" wire:click="$set('photo', {{ ($photo + 1) % count($images) }})" aria-label="Siguiente">→</button>
                                    </div>
                                </dialog>
                            @endif
                            @if($id && count($images) > 1)
                                @foreach($images as $i => $image)
                                    <button wire:click="$set('photo', {{ $i }})" class="p-1 bg-light border-0 m-1" aria-label="Foto {{ $i+1 }}"><img width="60" height="55" class="object-fit-contain" src="{{ asset('storage/'.$image) }}" alt=""></button>
                                @endforeach
                            @endif
                        </div>
                        <div class="p-3 d-flex flex-column {{ $id ? 'col-lg-6 p-lg-5' : 'flex-grow-1' }}">
                            <small>{{ $stock > 0 ? 'Disponible' : 'Agotado' }}</small>
                            <h2 class="h4 my-2">{{ $name }}</h2>
                            @if($tipo === 'armas')
                                <div class="specs d-flex flex-wrap gap-2 mb-3">
                                    @if($item->type?->name)<span class="badge">{{ $item->type->name }}</span>@endif
                                    @if($item->caliber?->name)<span class="badge">{{ $item->caliber->name }}</span>@endif
                                    @if($item->magazine_capacity > 0)
                                        <span class="badge">Cargador: {{ $item->magazine_capacity }} cartuchos</span>
                                    @endif
                                    @if($item->barrel_length_mm > 0)
                                        <span class="badge">Cañón: {{ $item->barrel_length_mm }} mm</span>
                                    @endif
                                    @php($hex = preg_match('/^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/i', (string) $item->color) ? $item->color : null)
                                    @if(filled($item->color_text) || $hex)
                                        <span class="badge">
                                            @if($hex)<span class="swatch" style="background-color: {{ $hex }}"></span>@endif
                                            {{ filled($item->color_text) ? $item->color_text : $hex }}
                                        </span>
                                    @endif
                                </div>
                            @else
                                <p>{{ $tipo === 'municiones' ? $item->rounds_per_box.' unidades por caja' : $item->category?->name }}</p>
                            @endif
                            @if($id)
                                @if($tipo === 'accesorios' && $item->compatibleBrandModel)
                                    <p>Compatible con {{ $item->compatibleBrandModel->brand?->name }} {{ $item->compatibleBrandModel->name }}</p>
                                @endif
                                <p style="white-space:pre-line">{{ $item->description }}</p>
                            @endif
                            <strong class="mt-auto fs-5">{{ is_numeric($price) ? 'Q '.number_format($price, 2) : 'Consultar precio' }}</strong>
                            @if($id)
                                @include('site.share')
                            @else
                                <a class="btn mt-3" href="{{ $detail }}">Ver detalle</a>
                            @endif
                            <a class="mt-3 text-center" href="https://wa.me/50232832297?text={{ rawurlencode('Hola, quiero información sobre '.$name.' '.$detail) }}"><x-fab-whatsapp class="network-icon" aria-hidden="true" /> Consultar por WhatsApp ↗</a>
                        </div>
                    </article>
                </div>
            @empty
                <p class="col-12">No hay productos con estos filtros.</p>
            @endforelse
            </div>
            @if(!$id && $items->hasPages())
                <nav class="my-4 d-flex gap-3 align-items-center">
                    <button class="btn" wire:click="previousPage" @disabled($items->onFirstPage())>Anterior</button>
                    {{ $items->currentPage() }} / {{ $items->lastPage() }}
                    <button class="btn" wire:click="nextPage" @disabled(!$items->hasMorePages())>Siguiente</button>
                </nav>
            @endif
        </section>
    </div>
</div>
