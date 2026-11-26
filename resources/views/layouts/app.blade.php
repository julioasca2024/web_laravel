<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteTitle ?? 'Biomedic Solutions' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        @if(($colorTheme ?? 'teal') == 'blue')
        :root { --primary: #2563eb; --primary-dark: #1d4ed8; --bg-dark: #1e3a5f; }
        @elseif(($colorTheme ?? 'teal') == 'green')
        :root { --primary: #059669; --primary-dark: #047857; --bg-dark: #064e3b; }
        @elseif(($colorTheme ?? 'teal') == 'sky')
        :root { --primary: #0284c7; --primary-dark: #0369a1; --bg-dark: #0c4a6e; }
        @elseif(($colorTheme ?? 'teal') == 'purple')
        :root { --primary: #7c3aed; --primary-dark: #6d28d9; --bg-dark: #1e1b4b; }
        @elseif(($colorTheme ?? 'teal') == 'red')
        :root { --primary: #dc2626; --primary-dark: #b91c1c; --bg-dark: #1c1917; }
        @else
        :root { --primary: #0d9488; --primary-dark: #0f766e; --bg-dark: #0a2540; }
        @endif
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
</head>
<body>
    <header class="header" x-data="{ open: false }">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="logo">{{ $siteTitle ?? 'Biomedic' }}</a>
            <button class="menu-toggle" @click="open = !open" aria-label="Menú">
                <span></span><span></span><span></span>
            </button>
            <nav :class="{ 'open': open }">
                <a href="{{ route('home') }}#mision" @click="open = false">Nosotros</a>
                <a href="{{ route('home') }}#equipos" @click="open = false">Equipos</a>
                <a href="{{ route('home') }}#servicios" @click="open = false">Servicios</a>
                <a href="{{ route('home') }}#contacto" @click="open = false">Contacto</a>
                <a href="{{ route('cart') }}" class="btn-outline" @click="open = false">Carrito</a>
            </nav>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <h4>{{ $siteTitle ?? 'Biomedic Solutions' }}</h4>
                <p>{{ $footerText ?? 'Equipos biomédicos de alta calidad y servicios de mantenimiento especializado.' }}</p>
                <div class="social-links">
                    @if(!empty($facebook) && ($facebookEnabled ?? '1') == '1')
                    <a href="{{ $facebook }}" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($instagram) && ($instagramEnabled ?? '1') == '1')
                    <a href="{{ $instagram }}" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if(!empty($whatsapp) && ($whatsappEnabled ?? '1') == '1')
                    <a href="{{ $whatsapp }}" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    @endif
                    @if(!empty($linkedin) && ($linkedinEnabled ?? '1') == '1')
                    <a href="{{ $linkedin }}" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    @endif
                </div>
            </div>
            <div class="footer-col">
                <h4>Contacto</h4>
                <p><i class="fas fa-phone"></i> {{ $phone ?? '+1 (555) 123-4567' }}</p>
                <p><i class="fas fa-envelope"></i> {{ $email ?? 'contacto@biomedsolutions.com' }}</p>
                <p><i class="fas fa-map-marker-alt"></i> {{ $locationText ?? 'Servicio a nivel nacional' }}</p>
            </div>
            <div class="footer-col footer-map">
                <h4>Ubicación</h4>
                @if(!empty($mapEmbed))
                <iframe 
                    src="{{ $mapEmbed }}" 
                    width="100%" 
                    height="180" 
                    style="border:0;border-radius:12px;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
                @else
                <p style="color:#94a3b8;">Mapa no configurado</p>
                @endif
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $siteTitle ?? 'Biomedic Solutions' }}. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
