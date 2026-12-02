@extends('layouts.app')
@section('content')

<!-- Hero -->
<section class="hero-medisur {{ ($heroFixed ?? '0') == '1' ? 'hero-fixed' : '' }}" style="--hero-text: {{ $heroTextColor ?? '#ffffff' }}; --hero-accent: {{ $heroAccentColor ?? '#14b8a6' }};" @if($parallaxEnabled == '1') data-parallax="{{ $parallaxIntensity }}" @endif>
    @if(($heroVideoEnabled ?? '0') == '1' && isset($videos) && $videos->count() > 0)
    <video class="hero-video" autoplay muted playsinline id="heroVideoPlayer">
        <source src="{{ asset($videos->first()->url) }}" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <script>
        const videos = @json($videos->pluck('url'));
        let currentVideo = 0;
        const player = document.getElementById('heroVideoPlayer');
        player.addEventListener('ended', function() {
            currentVideo = (currentVideo + 1) % videos.length;
            player.src = videos[currentVideo].startsWith('http') ? videos[currentVideo] : '{{ asset('') }}' + videos[currentVideo];
            player.play();
        });
    </script>
    @endif
    <div class="container hero-grid">
        <div class="hero-text">
            <span class="hero-label">— IMPORTACIÓN Y DISTRIBUCIÓN MÉDICA</span>
            <h1 style="color: {{ $heroTitleColor ?? '#ffffff' }};">{!! $heroTitle ?? 'La mejor tecnología<br><span>al servicio de la</span><br>salud' !!}</h1>
            <p style="color: {{ $heroDescColor ?? '#ffffff' }};">{{ $heroDescription ?? 'Somos proveedores de equipos médicos...' }}</p>
            <div class="hero-actions">
                <a href="#contacto" class="btn-outline-light" style="color: {{ $heroBtn1Color ?? '#ffffff' }}; border-color: {{ $heroBtn1Color ?? '#ffffff' }};">{{ $heroBtn1 ?? 'SOLICITAR COTIZACIÓN →' }}</a>
                <a href="#equipos" class="btn-text-light" style="color: {{ $heroBtn2Color ?? '#14b8a6' }};">{{ $heroBtn2 ?? 'Ver catálogo' }}</a>
            </div>
            <div class="hero-features">
                <span style="color: {{ $heroFeature1Color ?? '#ffffff' }};">{{ $heroFeature1 ?? 'REGISTRO SANITARIO' }}</span>
                <span style="color: {{ $heroFeature2Color ?? '#ffffff' }};">{{ $heroFeature2 ?? 'GARANTÍA 12 MESES' }}</span>
                <span style="color: {{ $heroFeature3Color ?? '#ffffff' }};">{{ $heroFeature3 ?? 'COBERTURA NACIONAL' }}</span>
            </div>
        </div>
        @if(($heroVideoEnabled ?? '0') != '1' || empty($heroVideo))
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1559757175-5700dde675bc?w=800" alt="Equipo médico" class="{{ $zoomEnabled == '1' ? 'img-zoom' : '' }}">
            <span class="hero-badge">EQUIPAMIENTO CERTIFICADO</span>
        </div>
        @endif
    </div>
</section>

<!-- Stats -->
<section class="stats-bar">
    <div class="container stats-grid">
        <div class="stat"><strong>{{ $stat1Num ?? '+12' }}</strong><span>{{ $stat1Text ?? 'Años abasteciendo al sector salud' }}</span></div>
        <div class="stat"><strong>{{ $stat2Num ?? '+850' }}</strong><span>{{ $stat2Text ?? 'Equipos instalados en el país' }}</span></div>
        <div class="stat"><strong>{{ $stat3Num ?? '24' }}</strong><span>{{ $stat3Text ?? 'Regiones con cobertura de entrega' }}</span></div>
        <div class="stat"><strong>{{ $stat4Num ?? '48 h' }}</strong><span>{{ $stat4Text ?? 'Respuesta promedio a cotizaciones' }}</span></div>
    </div>
</section>

<!-- Misión y Visión -->
<section id="mision" class="section">
    <div class="container">
        <div class="mission-grid">
            <div class="mission-card">
                <img src="{{ $missionImage ?? 'https://images.unsplash.com/photo-1516549655169-df83a0774514?w=800' }}" alt="Misión">
                <div class="mission-content">
                    <span class="section-label">— MISIÓN</span>
                    <h2>{{ $missionTitle ?? 'Nuestra Misión' }}</h2>
                    <p>{{ $missionText ?? 'Proveer equipos biomédicos de alta calidad y servicios de mantenimiento especializado que garanticen la seguridad del paciente y la eficiencia operativa de las instituciones de salud.' }}</p>
                </div>
            </div>
            <div class="mission-card">
                <img src="{{ $visionImage ?? 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800' }}" alt="Visión">
                <div class="mission-content">
                    <span class="section-label">— VISIÓN</span>
                    <h2>{{ $visionTitle ?? 'Nuestra Visión' }}</h2>
                    <p>{{ $visionText ?? 'Ser el proveedor líder de soluciones biomédicas en el Perú, reconocidos por la innovación, confiabilidad y el compromiso con el cuidado de la salud.' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About -->
<section class="section section-alt">
    <div class="container about-grid">
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=700" alt="Almacén">
            <span class="about-badge">ALMACÉN CENTRAL<br>Lima, Perú</span>
        </div>
        <div class="about-text">
            <span class="section-label">— SOMOS UNA EMPRESA PERUANA</span>
            <h2>Dedicada a la venta e importación de equipos médicos hospitalarios</h2>
            <p>Trabajamos junto a clínicas, hospitales, policlínicos y consultorios independientes para que cada área de atención cuente con equipamiento confiable. Cada equipo llega con documentación técnica, garantía y soporte de nuestro equipo de ingeniería.</p>
            <ul class="check-list">
                <li>Importación directa con registro sanitario vigente</li>
                <li>Stock local en Lima y despachos a todo el país</li>
                <li>Instalación, calibración y capacitación al personal</li>
            </ul>
            <a href="#equipos" class="btn-primary">EXPLORAR PRODUCTOS</a>
        </div>
    </div>
</section>

<!-- Catalog -->
<section id="equipos" class="section">
    <div class="container">
        <span class="section-label">— CATÁLOGO</span>
        <h2 class="section-title" style="text-align:left;">Equipos listos para tu institución</h2>
        <p style="max-width:600px;margin-bottom:1.5rem;color:#64748b;">Selecciona una línea y solicita una cotización formal con ficha técnica, plazos de entrega y condiciones de garantía.</p>
        
        <div x-data="{ filter: 'todos' }">
            <div class="filter-tabs">
                <button @click="filter='todos'" :class="filter==='todos' ? 'active' : ''">TODOS</button>
                @foreach($categories as $cat)
                <button @click="filter='{{ strtolower($cat->name) }}'" :class="filter==='{{ strtolower($cat->name) }}' ? 'active' : ''">{{ strtoupper($cat->name) }}</button>
                @endforeach
            </div>

            <div class="products-grid">
                @foreach($products as $p)
                <div class="product-card-medisur" x-show="filter === 'todos' || filter === '{{ strtolower($p->category) }}'" x-transition.opacity.duration.300ms>
                    @if($p->image)
                    <div class="product-image">
                        <img src="{{ $p->image }}" alt="{{ $p->name }}">
                    </div>
                    @endif
                    <div class="product-info">
                        <span class="product-category">{{ $p->category }}</span>
                        <h3>{{ $p->name }}</h3>
                        <p>{{ Str::limit($p->description, 80) }}</p>
                        <div class="product-footer">
                            <span class="product-price">{{ $p->currency ?? '$' }}{{ number_format($p->price, 0) }}</span>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->id }}">
                                <button type="submit" class="btn-add">SOLICITAR COTIZACIÓN →</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Trust -->
<section class="section section-alt">
    <div class="container">
        <span class="section-label">— GARANTÍA EN CADA COMPRA</span>
        <h2 class="section-title" style="text-align:left;">Por qué confiar en nosotros</h2>
        <div class="trust-grid">
            <div class="trust-card">
                <span class="trust-label">DESPACHO 48 H</span>
                <h3>Rapidez</h3>
                <p>Entregamos tus productos con seguridad y en el plazo establecido, con seguimiento de cada despacho.</p>
            </div>
            <div class="trust-card">
                <span class="trust-label">12 MESES</span>
                <h3>Garantía</h3>
                <p>Contamos con certificaciones oficiales y registro sanitario para todos nuestros equipos.</p>
            </div>
            <div class="trust-card">
                <span class="trust-label">PRECIOS B2B</span>
                <h3>Descuentos</h3>
                <p>Tenemos condiciones especiales para clientes constantes, licitaciones y compras por volumen.</p>
            </div>
        </div>
    </div>
</section>

<!-- Brands -->
<section class="section">
    <div class="container">
        <span class="section-label" style="text-align:center;display:block;">SOMOS IMPORTADORES CERTIFICADOS</span>
        <h2 class="section-title">Trabajamos con las mejores marcas del sector salud</h2>
        <div class="brands-carousel" style="--carousel-speed: {{ $carouselSpeed }}s;">
            <div class="brands-track">
                @foreach($brands as $brand)
                <div class="brand-item">
                    @if($brand->logo)
                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                    @else
                    <span>{{ $brand->name }}</span>
                    @endif
                </div>
                @endforeach
                @foreach($brands as $brand)
                <div class="brand-item">
                    @if($brand->logo)
                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                    @else
                    <span>{{ $brand->name }}</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        <p style="text-align:center;color:#64748b;margin-top:1.5rem;">Importamos equipos de fabricantes líderes a nivel mundial con documentación y registro sanitario.</p>
    </div>
</section>

<!-- Contact -->
<section id="contacto" class="section section-alt">
    <div class="container contact-medisur">
        <div>
            <span class="section-label">— DÉJANOS UN MENSAJE</span>
            <h2>Tenemos el mejor equipamiento médico para su institución</h2>
            <p>Completa el formulario y recibe una cotización formal con ficha técnica, disponibilidad y plazos de entrega.</p>
            <div class="contact-details">
                <p>📍 {{ $address ?? 'Av. Javier Prado Este 4200, Santiago de Surco, Lima' }}</p>
                <p>📞 {{ $phone ?? '+51 987 654 321' }}</p>
                <p>✉️ {{ $email ?? 'ventas@medisur.pe' }}</p>
                <p>🕐 {{ $schedule ?? 'Lun a vie, 8:30 a 18:00' }}</p>
            </div>
        </div>
        <form class="contact-form-medisur" action="#" method="POST">
            <div class="form-row">
                <input type="text" placeholder="Nombre y apellido *" required>
                <input type="text" placeholder="Institución">
            </div>
            <div class="form-row">
                <input type="email" placeholder="Correo electrónico *" required>
                <input type="text" placeholder="Teléfono o WhatsApp">
            </div>
            <div class="form-row">
                <select><option>Línea de interés</option><option>Equipos médicos</option><option>Ambulancias</option></select>
                <input type="text" placeholder="Equipo de interés">
            </div>
            <textarea placeholder="Cuéntanos qué necesitas *" rows="4" required></textarea>
            <button type="submit" class="btn-primary" style="width:100%;">ENVIAR SOLICITUD</button>
        </form>
    </div>
</section>

@endsection

<!-- Lightbox -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <img id="lightbox-img" src="" alt="">
    <span id="lightbox-title"></span>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    gsap.registerPlugin(ScrollTrigger);

    // Contadores animados
    if ('{{ $countersEnabled }}' === '1') {
        document.querySelectorAll('.stat strong').forEach(el => {
            const text = el.textContent;
            const num = parseInt(text.replace(/\D/g, ''));
            if (num) {
                const prefix = text.includes('+') ? '+' : '';
                const suffix = text.replace(/[\d+]/g, '');
                gsap.fromTo(el, { textContent: 0 }, {
                    textContent: num,
                    duration: 1.5,
                    ease: 'power2.out',
                    snap: { textContent: 1 },
                    scrollTrigger: { trigger: el, start: 'top 80%' },
                    onUpdate: function() {
                        el.textContent = prefix + Math.floor(this.targets()[0].textContent) + suffix;
                    }
                });
            }
        });
    }

    // Animación de entrada al scroll
    if ('{{ $scrollAnimEnabled }}' === '1') {
        gsap.utils.toArray('.product-card-medisur, .trust-card, .about-grid, .contact-medisur').forEach(el => {
            gsap.from(el, {
                opacity: 0,
                y: 40,
                duration: 0.8,
                ease: 'power2.out',
                scrollTrigger: { trigger: el, start: 'top 85%' }
            });
        });
    }

    // Parallax en hero
    if ('{{ $parallaxEnabled }}' === '1') {
        const intensity = parseFloat('{{ $parallaxIntensity }}') || 0.3;
        gsap.to('.hero-image img', {
            y: () => window.innerHeight * intensity,
            ease: 'none',
            scrollTrigger: {
                trigger: '.hero-medisur',
                start: 'top top',
                end: 'bottom top',
                scrub: true
            }
        });
    }
});
</script>


