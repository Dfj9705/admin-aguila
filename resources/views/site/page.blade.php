<!doctype html>
<html lang="es-GT" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title }} | Armería Águila Comandos</title>
    @isset($canonical)
        <link rel="canonical" href="{{ $canonical }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Armería Águila Comandos">
        <meta property="og:locale" content="es_GT">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:title" content="{{ $title }} · {{ $previewPrice }}">
        <meta property="og:description" content="Precio: {{ $previewPrice }} · Armería Águila Comandos">
        <meta property="og:image" content="{{ $previewImage }}">
        <meta property="og:image:alt" content="{{ $title }}">
    @endisset
    <link rel="icon" href="{{ asset('site/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('site/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/style.css') }}">
    @livewireStyles
</head>
<body>
<header>
    <nav class="container d-flex align-items-center flex-wrap gap-3 py-3">
        <a href="/" class="brand me-auto"><img width="61" src="/site/logo.png" alt=""> Águila Comandos</a>
        <div x-data="{open:false}" class="navigation">
            <button class="btn d-lg-none" @click="open=!open" :aria-expanded="open" aria-controls="menu">Menú</button>
            <div id="menu" class="d-lg-flex gap-4 align-items-center" :class="open ? 'expanded' : ''">
                @foreach(['inicio'=>'Inicio','productos'=>'Productos','quienes-somos'=>'Quiénes somos','mision-vision'=>'Misión y visión','contacto'=>'Contacto'] as $route=>$label)
                    <a @class(['active'=>request()->routeIs($route) || ($route === 'productos' && isset($tipo))]) href="{{ route($route) }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </nav>
</header>
@if(request()->routeIs('inicio'))
<section class="hero" x-data="{ second:false }" :class="{second}">
    <div class="container">
        <small>Armería · Jutiapa, Guatemala</small>
        <h1>Águila<br><em>Comandos</em></h1>
        <a class="btn" href="/productos/armas" :href="second ? '/productos/municiones' : '/productos/armas'" x-text="second ? 'Ver municiones →' : 'Ver armas →'">Ver armas →</a>
        <a class="ms-3 text-white" href="/contacto">Cómo llegar ↗</a>
        <div class="mt-4 d-flex gap-2">
            <button class="slide" @click="second=false" :aria-pressed="!second" aria-label="Armas"></button>
            <button class="slide" @click="second=true" :aria-pressed="second" aria-label="Municiones"></button>
        </div>
    </div>
</section>
@endif
<main class="container py-5">
    @if(request()->routeIs('inicio','productos'))
        <small>Catálogo</small>
        <h1 class="mb-4">Productos</h1>
        <div class="row g-3">
            @foreach(['armas','municiones','accesorios'] as $category)
                <div class="col-md-4">
                    <a class="category category-{{ $loop->iteration }}" href="/productos/{{ $category }}">
                        <small>0{{ $loop->iteration }} / 03</small>
                        <h2 class="mt-auto mb-0">{{ ucfirst($category) }} <span class="float-end">↗</span></h2>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <small>Águila Comandos / {{ isset($tipo) ? 'Catálogo' : 'Jutiapa' }}</small>
        <h1 class="mb-4">{{ $title }}</h1>
        @isset($tipo)
            <livewire:catalog :tipo="$tipo" :id="$id ?? null" />
        @else
            @if(request()->routeIs('contacto'))
                <livewire:contact />
            @elseif(request()->routeIs('quienes-somos'))
                <article class="copy">
                    <p>En Armería Águila Comandos nos especializamos en la comercialización responsable de armas de fuego, municiones y accesorios en Jutiapa.</p>
                    <p>Ofrecemos productos originales, asesoría técnica personalizada y atención confidencial. Acompañamos a cada cliente en la revisión de la documentación y promovemos el manejo seguro y responsable de nuestros productos.</p>
                    <a href="/mision-vision">Nuestra misión y visión →</a>
                </article>
            @else
                <article class="copy">
                    <h2>Misión</h2>
                    <p>En Águila Comandos, S. A. nos dedicamos a la compra, venta e importación de armas, municiones y accesorios militares. Brindamos asesoría personalizada basada en la experiencia de fuerzas especiales para atender a las familias y ciudadanos del oriente de Guatemala.</p>
                    <h2>Visión</h2>
                    <p>Aspiramos a liderar el mercado guatemalteco de productos de defensa personal y militar, con un compromiso constante con la seguridad ciudadana, la innovación y la calidad del servicio en Jutiapa y todo el oriente del país.</p>
                </article>
            @endif
        @endisset
    @endif
</main>
<footer class="py-5">
    <div class="container d-flex flex-wrap justify-content-between gap-4">
        <div><b>Armería Águila Comandos</b><br>Calle Escuela, zona 0, local A, Jutiapa<br><a href="https://www.google.com/maps/dir/?api=1&destination=armeria%20aguila%20comandos%2C%20jutiapa%2C%20jutiapa">Cómo llegar ↗</a></div>
        <div><a href="tel:+50277367641">+502 7736 7641</a><br><a href="https://wa.me/50232832297">WhatsApp · 3283 2297</a><br><a href="mailto:web@armeriaaguilacomandos.com">web@armeriaaguilacomandos.com</a></div>
        @include('site.social')
    </div>
</footer>
@livewireScripts
</body>
</html>
