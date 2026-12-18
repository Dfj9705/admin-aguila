<div class="row g-4">
    <div class="col-lg-5">
        <h2>Visítanos en Jutiapa</h2>
        <p>Calle Escuela, zona 0, local A</p>
        <p><a href="tel:+50277367641">Llamar al 7736 7641</a></p>
        <a class="btn" href="https://wa.me/50232832297">Abrir WhatsApp ↗</a>
    </div>
    <div class="col-lg-7">
        @if(config('site.key') && config('site.secret') && config('site.recipient'))
            <form class="panel p-3 p-md-4" x-data @submit.prevent="$wire.send(window.grecaptcha?.getResponse?.() || '')" @reset-captcha.window="window.grecaptcha?.reset?.()">
                @foreach(['name'=>'Nombre','email'=>'Correo electrónico','subject'=>'Asunto','message'=>'Mensaje'] as $field=>$label)
                    <label class="d-block mb-3">{{ $label }}
                        @if($field === 'message')
                            <textarea class="form-control" required rows="5" wire:model="message"></textarea>
                        @else
                            <input class="form-control" required type="{{ $field === 'email' ? 'email' : 'text' }}" wire:model="{{ $field }}">
                        @endif
                        @error($field)<span class="text-warning">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <div wire:ignore><div class="g-recaptcha" data-size="compact" data-theme="dark" data-sitekey="{{ config('site.key') }}"></div></div>
                @error('form')<p role="alert">{{ $message }}</p>@enderror
                @if(session('sent'))<p role="status">{{ session('sent') }}</p>@endif
                <button class="btn mt-3" wire:loading.attr="disabled">Enviar mensaje</button>
            </form>
            <script src="https://www.google.com/recaptcha/api.js?hl=es" async defer></script>
        @else
            <h2>Escríbenos</h2>
            <a href="mailto:web@armeriaaguilacomandos.com">web@armeriaaguilacomandos.com</a>
        @endif
    </div>
</div>
