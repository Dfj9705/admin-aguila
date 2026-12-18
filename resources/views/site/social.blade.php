<nav class="socials d-flex flex-wrap gap-2 align-items-center" aria-label="Redes sociales">
    @foreach([
        ['facebook-f', 'Facebook', 'https://www.facebook.com/share/1NmhsiXEEs/'],
        ['facebook', 'Facebook alternativo', 'https://www.facebook.com/share/18EFKQPoRt/'],
        ['instagram', 'Instagram', 'https://www.instagram.com/aguilacomandos/'],
        ['tiktok', 'TikTok', 'https://www.tiktok.com/@aguilacomandos'],
        ['whatsapp', 'WhatsApp', 'https://wa.me/50232832297'],
    ] as [$icon, $label, $url])
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" title="{{ $label }}">
            @svg('fab-'.$icon, 'network-icon', ['aria-hidden' => 'true'])
        </a>
    @endforeach
</nav>
