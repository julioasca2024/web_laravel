<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Biomedic</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #f1f5f9; margin: 0; }
        header { background: #0f172a; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 1100px; margin: 1.5rem auto; padding: 0 1rem; }
        .tabs { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .tab { padding: 0.7rem 1.2rem; background: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; color: #475569; }
        .tab.active { background: #0d9488; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .card { background: white; padding: 1.5rem; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.6rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        input, textarea, select { width: 100%; padding: 0.6rem; margin: 0.3rem 0 0.8rem; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; }
        label { font-weight: 500; font-size: 0.9rem; color: #334155; }
        button, .btn { background: #0d9488; color: white; border: none; padding: 0.6rem 1.2rem; border-radius: 6px; cursor: pointer; font-weight: 500; }
        button:hover { background: #0f766e; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .msg { background: #d1fae5; color: #065f46; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 700px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <span>Panel de Administración</span>
        <a href="{{ route('home') }}" style="color:white;text-decoration:none;" target="_blank">Ver sitio</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;margin-left:1rem;">
            @csrf
            <button type="submit" style="background:transparent;border:none;color:#f87171;cursor:pointer;font-size:0.95rem;">Cerrar sesión</button>
        </form>
    </header>
    <div class="container">
        @if(session('success'))
            <div class="msg">{{ session('success') }}</div>
        @endif

        <div class="tabs">
            <button class="tab active" onclick="showTab('productos')">Productos</button>
            <button class="tab" onclick="showTab('servicios')">Servicios</button>
            <button class="tab" onclick="showTab('banners')">Banners</button>
            <button class="tab" onclick="showTab('galeria')">Galería</button>
            <button class="tab" onclick="showTab('marcas')">Marcas</button>
            <button class="tab" onclick="showTab('videos')">Videos</button>
            <button class="tab" onclick="showTab('categorias')">Categorías</button>
            <button class="tab" onclick="showTab('usuarios')">Usuarios</button>
            <button class="tab" onclick="showTab('config')">Configuración</button>
        </div>

        <!-- Productos -->
        <div id="tab-productos" class="tab-content active">
            <div class="card">
                <h2>Productos</h2>
                <form method="POST" action="{{ route('admin.products.save') }}">
                    @csrf
                    <input type="hidden" name="product_id" id="product_id">
                    <div class="grid-2">
                        <div>
                            <label>Nombre</label>
                            <input type="text" name="name" required>
                        </div>
                        <div>
                            <label>Categoría</label>
                            <input type="text" name="category" required>
                        </div>
                    </div>
                    <label>Descripción</label>
                    <textarea name="description" rows="2"></textarea>
                    <div class="grid-2">
                        <div>
                            <label>URL de imagen</label>
                            <input type="text" name="image">
                        </div>
                        <div>
                            <label>Precio</label>
                            <div style="display:flex;gap:0.5rem;">
                                <select name="currency" style="width:80px;">
                                    <option value="$">$ USD</option>
                                    <option value="S/">S/ PEN</option>
                                    <option value="€">€ EUR</option>
                                </select>
                                <input type="number" step="0.01" name="price" required style="flex:1;">
                            </div>
                        </div>
                    </div>
                    <label><input type="checkbox" name="active" checked> Activo</label><br>
                    <button type="submit">Guardar producto</button>
                </form>
                <table>
                    <tr><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Acciones</th></tr>
                    @foreach($products as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->category }}</td>
                        <td>{{ $p->currency ?? '$' }}{{ number_format($p->price, 0) }}</td>
                        <td>
                            <button type="button" onclick='editProduct({{ json_encode($p) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.products.delete', $p->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Servicios -->
        <div id="tab-servicios" class="tab-content">
            <div class="card">
                <h2>Servicios</h2>
                <form method="POST" action="{{ route('admin.services.save') }}">
                    @csrf
                    <input type="hidden" name="service_id" id="service_id">
                    <label>Título</label>
                    <input type="text" name="title" required>
                    <label>Descripción</label>
                    <textarea name="description" rows="2"></textarea>
                    <label>Icono (shield, tool, graduation, file-text)</label>
                    <input type="text" name="icon">
                    <label><input type="checkbox" name="active" checked> Activo</label><br>
                    <button type="submit">Guardar servicio</button>
                </form>
                <table>
                    <tr><th>Servicio</th><th>Icono</th><th>Acciones</th></tr>
                    @foreach($services as $s)
                    <tr>
                        <td>{{ $s->title }}</td>
                        <td>{{ $s->icon }}</td>
                        <td>
                            <button type="button" onclick='editService({{ json_encode($s) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.services.delete', $s->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Banners -->
        <div id="tab-banners" class="tab-content">
            <div class="card">
                <h2>Banners (Slider)</h2>
                <form method="POST" action="{{ route('admin.banners.save') }}">
                    @csrf
                    <input type="hidden" name="banner_id" id="banner_id">
                    <div class="grid-2">
                        <div>
                            <label>Título</label>
                            <input type="text" name="title" required>
                        </div>
                        <div>
                            <label>Subtítulo</label>
                            <input type="text" name="subtitle">
                        </div>
                    </div>
                    <label>URL de imagen (fondo)</label>
                    <input type="text" name="image" required>
                    <div class="grid-2">
                        <div>
                            <label>Texto del botón</label>
                            <input type="text" name="button_text">
                        </div>
                        <div>
                            <label>Enlace del botón</label>
                            <input type="text" name="button_link">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div>
                            <label>Orden</label>
                            <input type="number" name="order" value="0">
                        </div>
                        <div style="display:flex;align-items:center;padding-top:1.5rem;">
                            <label><input type="checkbox" name="active" checked> Activo</label>
                        </div>
                    </div>
                    <button type="submit">Guardar banner</button>
                </form>
                <table>
                    <tr><th>Título</th><th>Orden</th><th>Acciones</th></tr>
                    @foreach($banners as $b)
                    <tr>
                        <td>{{ $b->title }}</td>
                        <td>{{ $b->order }}</td>
                        <td>
                            <button type="button" onclick='editBanner({{ json_encode($b) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.banners.delete', $b->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Galería -->
        <div id="tab-galeria" class="tab-content">
            <div class="card">
                <h2>Galería de Imágenes</h2>
                
                <h3 style="margin-bottom:1rem;">Subida masiva</h3>
                <form method="POST" action="{{ route('admin.gallery.upload') }}" enctype="multipart/form-data" style="margin-bottom:2rem;padding:1rem;background:#f8fafc;border-radius:8px;">
                    @csrf
                    <input type="file" name="images[]" multiple accept="image/*" required style="margin-bottom:0.5rem;">
                    <button type="submit">Subir imágenes</button>
                    <p style="font-size:0.8rem;color:#64748b;margin-top:0.5rem;">Puedes seleccionar varias imágenes a la vez (máx. 5MB cada una)</p>
                </form>

                <h3 style="margin-bottom:1rem;">Agregar individual</h3>
                <form method="POST" action="{{ route('admin.gallery.save') }}">
                    @csrf
                    <input type="hidden" name="gallery_id" id="gallery_id">
                    <label>Título</label>
                    <input type="text" name="title" required>
                    <label>URL de imagen</label>
                    <input type="url" name="image" required>
                    <label>Categoría (opcional)</label>
                    <input type="text" name="category">
                    <label>Orden</label>
                    <input type="number" name="order" value="0">
                    <label><input type="checkbox" name="active" checked> Activo</label><br>
                    <button type="submit">Guardar imagen</button>
                </form>
                <table>
                    <tr><th>Título</th><th>Orden</th><th>Acciones</th></tr>
                    @foreach($gallery as $g)
                    <tr>
                        <td>{{ $g->title }}</td>
                        <td>{{ $g->order }}</td>
                        <td>
                            <button type="button" onclick='editGallery({{ json_encode($g) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.gallery.delete', $g->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Marcas -->
        <div id="tab-marcas" class="tab-content">
            <div class="card">
                <h2>Marcas</h2>
                <form method="POST" action="{{ route('admin.brands.save') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="brand_id" id="brand_id">
                    <label>Nombre</label>
                    <input type="text" name="name" required>
                    <label>Subir logo</label>
                    <input type="file" name="logo_file" accept="image/*">
                    <label>O URL de logo</label>
                    <input type="text" name="logo" placeholder="https://... o /uploads/...">
                    <label>Orden</label>
                    <input type="number" name="order" value="0">
                    <label><input type="checkbox" name="active" checked> Activo</label><br>
                    <button type="submit">Guardar marca</button>
                </form>
                <table>
                    <tr><th>Nombre</th><th>Orden</th><th>Acciones</th></tr>
                    @foreach($brands as $b)
                    <tr>
                        <td>{{ $b->name }}</td>
                        <td>{{ $b->order }}</td>
                        <td>
                            <button type="button" onclick='editBrand({{ json_encode($b) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.brands.delete', $b->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Videos -->
        <div id="tab-videos" class="tab-content">
            <div class="card">
                <h2>Secuencia de Videos</h2>
                <form method="POST" action="{{ route('admin.videos.save') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="video_id" id="video_id">
                    <label>Título (opcional)</label>
                    <input type="text" name="title">
                    <label>Subir video (MP4)</label>
                    <input type="file" name="video_file" accept="video/mp4">
                    <label>O URL del video</label>
                    <input type="text" name="url" placeholder="/uploads/video.mp4 o https://...">
                    <label>Orden</label>
                    <input type="number" name="order" value="0">
                    <label><input type="checkbox" name="active" checked> Activo</label><br>
                    <button type="submit">Guardar video</button>
                </form>
                <table>
                    <tr><th>Título</th><th>URL</th><th>Orden</th><th>Acciones</th></tr>
                    @foreach($videos as $v)
                    <tr>
                        <td>{{ $v->title ?? '-' }}</td>
                        <td>{{ Str::limit($v->url, 40) }}</td>
                        <td>{{ $v->order }}</td>
                        <td>
                            <button type="button" onclick='editVideo({{ json_encode($v) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.videos.delete', $v->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Categorías -->
        <div id="tab-categorias" class="tab-content">
            <div class="card">
                <h2>Categorías de Productos</h2>
                <form method="POST" action="{{ route('admin.categories.save') }}">
                    @csrf
                    <input type="hidden" name="category_id" id="category_id">
                    <label>Nombre</label>
                    <input type="text" name="name" required>
                    <label>Categoría padre (opcional)</label>
                    <select name="parent_id">
                        <option value="">Ninguna (categoría principal)</option>
                        @foreach($categories->where('parent_id', null) as $parent)
                        <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                        @endforeach
                    </select>
                    <label>Orden</label>
                    <input type="number" name="order" value="0">
                    <label><input type="checkbox" name="active" checked> Activo</label><br>
                    <button type="submit">Guardar categoría</button>
                </form>
                <table>
                    <tr><th>Nombre</th><th>Padre</th><th>Orden</th><th>Acciones</th></tr>
                    @foreach($categories as $c)
                    <tr>
                        <td>{{ $c->parent_id ? '— ' : '' }}{{ $c->name }}</td>
                        <td>{{ $c->parent->name ?? '-' }}</td>
                        <td>{{ $c->order }}</td>
                        <td>
                            <button type="button" onclick='editCategory({{ json_encode($c) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.categories.delete', $c->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Usuarios -->
        <div id="tab-usuarios" class="tab-content">
            <div class="card">
                <h2>Usuarios</h2>
                <form method="POST" action="{{ route('admin.users.save') }}">
                    @csrf
                    <input type="hidden" name="user_id" id="user_id">
                    <label>Nombre</label>
                    <input type="text" name="name" required>
                    <label>Email</label>
                    <input type="email" name="email" required>
                    <label>Contraseña (dejar vacío para no cambiar)</label>
                    <input type="password" name="password">
                    <label>Rol</label>
                    <select name="role_id">
                        <option value="">Sin rol</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Guardar usuario</button>
                </form>
                <table>
                    <tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr>
                    @foreach($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->role->name ?? '-' }}</td>
                        <td>
                            <button type="button" onclick='editUser({{ json_encode($u) }})' style="background:#0ea5e9;margin-right:0.5rem;">Editar</button>
                            <form action="{{ route('admin.users.delete', $u->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <!-- Configuración -->
        <div id="tab-config" class="tab-content">
            <div class="card">
                <h2>Configuración del Sitio</h2>
                <form method="POST" action="{{ route('admin.settings.save') }}">
                    @csrf
                    <div class="grid-2">
                        <div>
                            <label>Título del sitio</label>
                            <input type="text" name="site_title" value="{{ \App\Models\Setting::get('site_title', '') }}">
                        </div>
                        <div>
                            <label>Teléfono</label>
                            <input type="text" name="phone" value="{{ \App\Models\Setting::get('phone', '') }}">
                        </div>
                    </div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ \App\Models\Setting::get('email', '') }}">
                    <label>Dirección</label>
                    <input type="text" name="address" value="{{ \App\Models\Setting::get('address', '') }}">
                    <label>Horario de atención</label>
                    <input type="text" name="schedule" value="{{ \App\Models\Setting::get('schedule', '') }}">
                    <label>Texto del pie de página</label>
                    <textarea name="footer_text" rows="2">{{ \App\Models\Setting::get('footer_text', '') }}</textarea>
                    <label>Texto de ubicación (pie)</label>
                    <input type="text" name="location_text" value="{{ \App\Models\Setting::get('location_text', '') }}">
                    
                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Redes Sociales</h3>
                    <div class="grid-2">
                        <div>
                            <label>Facebook</label>
                            <input type="url" name="facebook" placeholder="https://facebook.com/..." value="{{ \App\Models\Setting::get('facebook', '') }}">
                            <label><input type="checkbox" name="facebook_enabled" value="1" {{ \App\Models\Setting::get('facebook_enabled', '1') == '1' ? 'checked' : '' }}> Mostrar</label>
                        </div>
                        <div>
                            <label>Instagram</label>
                            <input type="url" name="instagram" placeholder="https://instagram.com/..." value="{{ \App\Models\Setting::get('instagram', '') }}">
                            <label><input type="checkbox" name="instagram_enabled" value="1" {{ \App\Models\Setting::get('instagram_enabled', '1') == '1' ? 'checked' : '' }}> Mostrar</label>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div>
                            <label>WhatsApp</label>
                            <input type="url" name="whatsapp" placeholder="https://wa.me/..." value="{{ \App\Models\Setting::get('whatsapp', '') }}">
                            <label><input type="checkbox" name="whatsapp_enabled" value="1" {{ \App\Models\Setting::get('whatsapp_enabled', '1') == '1' ? 'checked' : '' }}> Mostrar</label>
                        </div>
                        <div>
                            <label>LinkedIn</label>
                            <input type="url" name="linkedin" placeholder="https://linkedin.com/..." value="{{ \App\Models\Setting::get('linkedin', '') }}">
                            <label><input type="checkbox" name="linkedin_enabled" value="1" {{ \App\Models\Setting::get('linkedin_enabled', '1') == '1' ? 'checked' : '' }}> Mostrar</label>
                        </div>
                    </div>
                    
                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Misión y Visión</h3>
                    <label>Título Misión</label>
                    <input type="text" name="mission_title" value="{{ \App\Models\Setting::get('mission_title', 'Nuestra Misión') }}">
                    <label>Texto Misión</label>
                    <textarea name="mission_text" rows="3">{{ \App\Models\Setting::get('mission_text', '') }}</textarea>
                    <label>Imagen Misión (URL)</label>
                    <input type="url" name="mission_image" value="{{ \App\Models\Setting::get('mission_image', '') }}">
                    <label>Título Visión</label>
                    <input type="text" name="vision_title" value="{{ \App\Models\Setting::get('vision_title', 'Nuestra Visión') }}">
                    <label>Texto Visión</label>
                    <textarea name="vision_text" rows="3">{{ \App\Models\Setting::get('vision_text', '') }}</textarea>
                    <label>Imagen Visión (URL)</label>
                    <input type="url" name="vision_image" value="{{ \App\Models\Setting::get('vision_image', '') }}">

                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Video Hero</h3>
                    <label><input type="checkbox" name="hero_video_enabled" value="1" {{ \App\Models\Setting::get('hero_video_enabled') == '1' ? 'checked' : '' }}> Activar video de fondo</label>
                    <label>URL del video (MP4)</label>
                    <input type="text" name="hero_video" value="{{ \App\Models\Setting::get('hero_video') }}" placeholder="https://... o /uploads/video.mp4">
                    <label><input type="checkbox" name="hero_fixed" value="1" {{ \App\Models\Setting::get('hero_fixed') == '1' ? 'checked' : '' }}> Hero fijo (no baja al hacer scroll)</label>

                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Estadísticas</h3>
                    <div style="display:grid;grid-template-columns:1fr 2fr;gap:0.5rem;">
                        <input type="text" name="stat1_num" value="{{ \App\Models\Setting::get('stat1_num', '+12') }}" placeholder="Número">
                        <input type="text" name="stat1_text" value="{{ \App\Models\Setting::get('stat1_text', 'Años abasteciendo al sector salud') }}" placeholder="Texto">
                        <input type="text" name="stat2_num" value="{{ \App\Models\Setting::get('stat2_num', '+850') }}">
                        <input type="text" name="stat2_text" value="{{ \App\Models\Setting::get('stat2_text', 'Equipos instalados en el país') }}">
                        <input type="text" name="stat3_num" value="{{ \App\Models\Setting::get('stat3_num', '24') }}">
                        <input type="text" name="stat3_text" value="{{ \App\Models\Setting::get('stat3_text', 'Regiones con cobertura de entrega') }}">
                        <input type="text" name="stat4_num" value="{{ \App\Models\Setting::get('stat4_num', '48 h') }}">
                        <input type="text" name="stat4_text" value="{{ \App\Models\Setting::get('stat4_text', 'Respuesta promedio a cotizaciones') }}">
                    </div>

                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Tema de colores</h3>
                    <select name="color_theme">
                        <option value="teal" {{ \App\Models\Setting::get('color_theme') == 'teal' ? 'selected' : '' }}>Teal Médico</option>
                        <option value="blue" {{ \App\Models\Setting::get('color_theme') == 'blue' ? 'selected' : '' }}>Azul Confianza</option>
                        <option value="green" {{ \App\Models\Setting::get('color_theme') == 'green' ? 'selected' : '' }}>Verde Salud</option>
                        <option value="sky" {{ \App\Models\Setting::get('color_theme') == 'sky' ? 'selected' : '' }}>Azul Corporativo</option>
                        <option value="purple" {{ \App\Models\Setting::get('color_theme') == 'purple' ? 'selected' : '' }}>Morado Premium</option>
                        <option value="red" {{ \App\Models\Setting::get('color_theme') == 'red' ? 'selected' : '' }}>Rojo Urgencia</option>
                    </select>

                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Colores del Hero</h3>
                    <label>Color del texto</label>
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <input type="color" name="hero_text_color" value="{{ \App\Models\Setting::get('hero_text_color', '#ffffff') }}" style="width:80px;height:50px;padding:0;border:2px solid #ccc;border-radius:8px;cursor:pointer;">
                        <input type="text" value="{{ \App\Models\Setting::get('hero_text_color', '#ffffff') }}" readonly style="width:100px;background:#f8f9fa;">
                    </div>
                    <label>Color de acento (título destacado)</label>
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <input type="color" name="hero_accent_color" value="{{ \App\Models\Setting::get('hero_accent_color', '#14b8a6') }}" style="width:80px;height:50px;padding:0;border:2px solid #ccc;border-radius:8px;cursor:pointer;">
                        <input type="text" value="{{ \App\Models\Setting::get('hero_accent_color', '#14b8a6') }}" readonly style="width:100px;background:#f8f9fa;">
                    </div>
                    
                    <label>Características del hero</label>
                    <div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:0.5rem;">
                        <input type="text" name="hero_feature1" value="{{ \App\Models\Setting::get('hero_feature1', 'REGISTRO SANITARIO') }}" style="flex:1;">
                        <input type="color" name="hero_feature1_color" value="{{ \App\Models\Setting::get('hero_feature1_color', '#ffffff') }}" style="width:50px;height:40px;border:2px solid #ccc;border-radius:6px;">
                    </div>
                    <div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:0.5rem;">
                        <input type="text" name="hero_feature2" value="{{ \App\Models\Setting::get('hero_feature2', 'GARANTÍA 12 MESES') }}" style="flex:1;">
                        <input type="color" name="hero_feature2_color" value="{{ \App\Models\Setting::get('hero_feature2_color', '#ffffff') }}" style="width:50px;height:40px;border:2px solid #ccc;border-radius:6px;">
                    </div>
                    <div style="display:flex;gap:0.5rem;align-items:center;">
                        <input type="text" name="hero_feature3" value="{{ \App\Models\Setting::get('hero_feature3', 'COBERTURA NACIONAL') }}" style="flex:1;">
                        <input type="color" name="hero_feature3_color" value="{{ \App\Models\Setting::get('hero_feature3_color', '#ffffff') }}" style="width:50px;height:40px;border:2px solid #ccc;border-radius:6px;">
                    </div>

                    <h3 style="margin:1.5rem 0 1rem;padding-top:1rem;border-top:1px solid #e2e8f0;">Textos del Hero</h3>
                    <label>Título</label>
                    <div style="display:flex;gap:0.5rem;align-items:start;">
                        <textarea name="hero_title" rows="2" style="flex:1;">{{ \App\Models\Setting::get('hero_title', 'La mejor tecnología<br><span>al servicio de la</span><br>salud') }}</textarea>
                        <input type="color" name="hero_title_color" value="{{ \App\Models\Setting::get('hero_title_color', '#ffffff') }}" style="width:50px;height:50px;border:2px solid #ccc;border-radius:6px;">
                    </div>
                    <label>Descripción</label>
                    <div style="display:flex;gap:0.5rem;align-items:start;">
                        <textarea name="hero_description" rows="2" style="flex:1;">{{ \App\Models\Setting::get('hero_description', 'Somos proveedores de equipos médicos...') }}</textarea>
                        <input type="color" name="hero_desc_color" value="{{ \App\Models\Setting::get('hero_desc_color', '#ffffff') }}" style="width:50px;height:50px;border:2px solid #ccc;border-radius:6px;">
                    </div>
                    <label>Botón 1</label>
                    <div style="display:flex;gap:0.5rem;align-items:center;">
                        <input type="text" name="hero_btn1" value="{{ \App\Models\Setting::get('hero_btn1', 'SOLICITAR COTIZACIÓN →') }}" style="flex:1;">
                        <input type="color" name="hero_btn1_color" value="{{ \App\Models\Setting::get('hero_btn1_color', '#ffffff') }}" style="width:50px;height:40px;border:2px solid #ccc;border-radius:6px;">
                    </div>
                    <label>Botón 2</label>
                    <div style="display:flex;gap:0.5rem;align-items:center;">
                        <input type="text" name="hero_btn2" value="{{ \App\Models\Setting::get('hero_btn2', 'Ver catálogo') }}" style="flex:1;">
                        <input type="color" name="hero_btn2_color" value="{{ \App\Models\Setting::get('hero_btn2_color', '#14b8a6') }}" style="width:50px;height:40px;border:2px solid #ccc;border-radius:6px;">
                    </div>
                    <label><input type="checkbox" name="parallax_enabled" value="1" {{ \App\Models\Setting::get('parallax_enabled', '1') == '1' ? 'checked' : '' }}> Parallax en hero</label><br>
                    <label>Intensidad parallax (0.1 - 0.5)</label>
                    <input type="number" step="0.1" min="0.1" max="0.5" name="parallax_intensity" value="{{ \App\Models\Setting::get('parallax_intensity', '0.3') }}">
                    <label><input type="checkbox" name="zoom_enabled" value="1" {{ \App\Models\Setting::get('zoom_enabled', '1') == '1' ? 'checked' : '' }}> Zoom en imágenes</label><br>
                    <label><input type="checkbox" name="counters_enabled" value="1" {{ \App\Models\Setting::get('counters_enabled', '1') == '1' ? 'checked' : '' }}> Contadores animados</label><br>
                    <label><input type="checkbox" name="scroll_anim_enabled" value="1" {{ \App\Models\Setting::get('scroll_anim_enabled', '1') == '1' ? 'checked' : '' }}> Animación al hacer scroll</label><br>
                    <label>Velocidad carrusel marcas (segundos)</label>
                    <input type="number" name="carousel_speed" value="{{ \App\Models\Setting::get('carousel_speed', '20') }}">
                    <label>Velocidad slider (ms)</label>
                    <input type="number" name="slider_speed" value="{{ \App\Models\Setting::get('slider_speed', '5000') }}">
                    <label>Transición slider</label>
                    <select name="slider_transition">
                        <option value="fade" {{ \App\Models\Setting::get('slider_transition', 'fade') == 'fade' ? 'selected' : '' }}>Fade</option>
                        <option value="slide" {{ \App\Models\Setting::get('slider_transition', 'fade') == 'slide' ? 'selected' : '' }}>Slide</option>
                    </select>
                    <label>URL del mapa embebido</label>
                    <textarea name="map_embed" rows="3" placeholder="https://www.google.com/maps/embed?pb=...">{{ \App\Models\Setting::get('map_embed', '') }}</textarea>
                    <p style="font-size:0.85rem;color:#64748b;margin-top:0;">En Google Maps: Compartir → Insertar un mapa → copia la URL del src.</p>
                    <button type="submit" style="margin-top:1rem;">Guardar configuración</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showTab(name) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.getElementById('tab-' + name).classList.add('active');
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(t => {
                if (t.textContent.toLowerCase().includes(name.substring(0, 4))) t.classList.add('active');
            });
        }

        function editProduct(p) {
            document.getElementById('product_id').value = p.id;
            document.querySelector('#tab-productos input[name="name"]').value = p.name || '';
            document.querySelector('#tab-productos input[name="category"]').value = p.category || '';
            document.querySelector('#tab-productos textarea[name="description"]').value = p.description || '';
            document.querySelector('#tab-productos input[name="image"]').value = p.image || '';
            document.querySelector('#tab-productos input[name="price"]').value = p.price || '';
            document.querySelector('#tab-productos input[name="active"]').checked = p.active == 1;
            showTab('productos');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function editService(s) {
            document.getElementById('service_id').value = s.id;
            document.querySelector('#tab-servicios input[name="title"]').value = s.title || '';
            document.querySelector('#tab-servicios textarea[name="description"]').value = s.description || '';
            document.querySelector('#tab-servicios input[name="icon"]').value = s.icon || '';
            document.querySelector('#tab-servicios input[name="active"]').checked = s.active == 1;
            showTab('servicios');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function editBanner(b) {
            document.getElementById('banner_id').value = b.id;
            document.querySelector('#tab-banners input[name="title"]').value = b.title || '';
            document.querySelector('#tab-banners input[name="subtitle"]').value = b.subtitle || '';
            document.querySelector('#tab-banners input[name="image"]').value = b.image || '';
            document.querySelector('#tab-banners input[name="button_text"]').value = b.button_text || '';
            document.querySelector('#tab-banners input[name="button_link"]').value = b.button_link || '';
            document.querySelector('#tab-banners input[name="order"]').value = b.order || 0;
            document.querySelector('#tab-banners input[name="active"]').checked = b.active == 1;
            showTab('banners');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function editGallery(g) {
            document.getElementById('gallery_id').value = g.id;
            document.querySelector('#tab-galeria input[name="title"]').value = g.title || '';
            document.querySelector('#tab-galeria input[name="image"]').value = g.image || '';
            document.querySelector('#tab-galeria input[name="category"]').value = g.category || '';
            document.querySelector('#tab-galeria input[name="order"]').value = g.order || 0;
            document.querySelector('#tab-galeria input[name="active"]').checked = g.active == 1;
            showTab('galeria');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function editBrand(b) {
            document.getElementById('brand_id').value = b.id;
            document.querySelector('#tab-marcas input[name="name"]').value = b.name || '';
            document.querySelector('#tab-marcas input[name="logo"]').value = b.logo || '';
            document.querySelector('#tab-marcas input[name="order"]').value = b.order || 0;
            document.querySelector('#tab-marcas input[name="active"]').checked = b.active == 1;
            showTab('marcas');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function editCategory(c) {
            document.getElementById('category_id').value = c.id;
            document.querySelector('#tab-categorias input[name="name"]').value = c.name || '';
            document.querySelector('#tab-categorias select[name="parent_id"]').value = c.parent_id || '';
            document.querySelector('#tab-categorias input[name="order"]').value = c.order || 0;
            document.querySelector('#tab-categorias input[name="active"]').checked = c.active == 1;
            showTab('categorias');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function editUser(u) {
            document.getElementById('user_id').value = u.id;
            document.querySelector('#tab-usuarios input[name="name"]').value = u.name || '';
            document.querySelector('#tab-usuarios input[name="email"]').value = u.email || '';
            document.querySelector('#tab-usuarios select[name="role_id"]').value = u.role_id || '';
            showTab('usuarios');
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    </script>
</body>
</html>
