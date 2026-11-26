<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario admin (no falla si ya existe)
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@biomedic.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Productos
        DB::table('products')->insert([
            [
                'name' => 'Monitor de Signos Vitales Multiparamétrico',
                'description' => 'Monitor de 12 pulgadas con medición de ECG, SpO2, NIBP, temperatura y respiración.',
                'category' => 'Monitores',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800',
                'price' => 4500.00,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Desfibrilador Automático AED',
                'description' => 'Desfibrilador externo automático con análisis de ritmo y guía de voz.',
                'category' => 'Emergencia',
                'image' => 'https://cdn.pixabay.com/photo/2023/08/30/10/07/medicine-8222979_1280.jpg',
                'price' => 2800.00,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Electrocardiógrafo de 12 Derivaciones',
                'description' => 'ECG digital con interpretación automática y conectividad USB/WiFi.',
                'category' => 'Diagnóstico',
                'image' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?w=800',
                'price' => 3200.00,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bomba de Infusión Volumétrica',
                'description' => 'Bomba de infusión de alta precisión para terapia intravenosa.',
                'category' => 'Terapia',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=800',
                'price' => 1900.00,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Servicios
        DB::table('services')->insert([
            [
                'title' => 'Mantenimiento Preventivo',
                'description' => 'Revisiones programadas para garantizar el funcionamiento óptimo y prolongar la vida útil de tus equipos.',
                'icon' => 'shield',
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Mantenimiento Correctivo',
                'description' => 'Reparación rápida y efectiva de fallas. Servicio técnico especializado con repuestos originales.',
                'icon' => 'tool',
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Calibración y Certificación',
                'description' => 'Calibración certificada según normas internacionales. Informes técnicos para auditorías.',
                'icon' => 'graduation',
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Contratos de Mantenimiento',
                'description' => 'Planes anuales con visitas programadas, prioridad en atención y descuentos en repuestos.',
                'icon' => 'file-text',
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Marcas
        $brands = ['Mindray', 'Philips Healthcare', 'GE HealthCare', 'Dräger', 'Welch Allyn', 'Stryker', 'Hillrom', 'Contec', 'Riester', 'Midmark'];
        foreach ($brands as $i => $name) {
            DB::table('brands')->updateOrInsert(
                ['name' => $name],
                ['active' => 1, 'order' => $i, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Categorías
        $categories = ['Monitores', 'Emergencia', 'Diagnóstico', 'Terapia', 'Mobiliario'];
        foreach ($categories as $i => $name) {
            DB::table('categories')->updateOrInsert(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name, 'active' => 1, 'order' => $i, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Settings (no falla si ya existen)
        $settings = [
            'site_title' => 'Biomedic Solutions',
            'phone' => '+51 987 654 321',
            'email' => 'ventas@medisur.pe',
            'address' => 'Av. Javier Prado Este 4200, Santiago de Surco, Lima',
            'schedule' => 'Lun a vie, 8:30 a 18:00',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'whatsapp' => 'https://wa.me/51987654321',
            'linkedin' => 'https://linkedin.com',
            'map_embed' => '',
        ];
        foreach ($settings as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Banners
        DB::table('banners')->insert([
            [
                'title' => 'Equipos Biomédicos de Alta Calidad',
                'subtitle' => 'Monitores, desfibriladores, ECG y más. Tecnología para salvar vidas.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1600',
                'button_text' => 'Ver Catálogo',
                'button_link' => '#equipos',
                'active' => 1,
                'order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Mantenimiento Preventivo y Correctivo',
                'subtitle' => 'Servicio técnico especializado. Respuesta en menos de 24 horas.',
                'image' => 'https://images.unsplash.com/photo-1559757175-5700dde675bc?w=1600',
                'button_text' => 'Solicitar Servicio',
                'button_link' => '#contacto',
                'active' => 1,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
