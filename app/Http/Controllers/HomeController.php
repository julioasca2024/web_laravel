<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('active', true)->orderBy('name')->get();
        $services = Service::where('active', true)->get();
        $banners = Banner::where('active', true)->orderBy('order')->get();
        $gallery = Gallery::where('active', true)->orderBy('order')->get();
        $brands = Brand::where('active', true)->orderBy('order')->get();
        $categories = Category::where('active', true)->orderBy('order')->get();
        $videos = Video::where('active', true)->orderBy('order')->get();
        $siteTitle = Setting::get('site_title', 'Biomedic Solutions');
        $phone = Setting::get('phone', '');
        $email = Setting::get('email', '');
        $facebook = Setting::get('facebook', '');
        $instagram = Setting::get('instagram', '');
        $whatsapp = Setting::get('whatsapp', '');
        $linkedin = Setting::get('linkedin', '');
        $mapEmbed = Setting::get('map_embed', '');
        $facebookEnabled = Setting::get('facebook_enabled', '1');
        $instagramEnabled = Setting::get('instagram_enabled', '1');
        $whatsappEnabled = Setting::get('whatsapp_enabled', '1');
        $linkedinEnabled = Setting::get('linkedin_enabled', '1');
        $address = Setting::get('address', 'Av. Javier Prado Este 4200, Santiago de Surco, Lima');
        $schedule = Setting::get('schedule', 'Lun a vie, 8:30 a 18:00');
        $footerText = Setting::get('footer_text', 'Equipos biomédicos de alta calidad y servicios de mantenimiento especializado.');
        $locationText = Setting::get('location_text', 'Servicio a nivel nacional');
        $parallaxEnabled = Setting::get('parallax_enabled', '1');
        $parallaxIntensity = Setting::get('parallax_intensity', '0.3');
        $zoomEnabled = Setting::get('zoom_enabled', '1');
        $countersEnabled = Setting::get('counters_enabled', '1');
        $scrollAnimEnabled = Setting::get('scroll_anim_enabled', '1');
        $carouselSpeed = Setting::get('carousel_speed', '20');
        $missionTitle = Setting::get('mission_title', 'Nuestra Misión');
        $missionText = Setting::get('mission_text', 'Proveer equipos biomédicos de alta calidad y servicios de mantenimiento especializado que garanticen la seguridad del paciente y la eficiencia operativa de las instituciones de salud.');
        $missionImage = Setting::get('mission_image', 'https://images.unsplash.com/photo-1516549655169-df83a0774514?w=800');
        $visionTitle = Setting::get('vision_title', 'Nuestra Visión');
        $visionText = Setting::get('vision_text', 'Ser el proveedor líder de soluciones biomédicas en el Perú, reconocidos por la innovación, confiabilidad y el compromiso con el cuidado de la salud.');
        $visionImage = Setting::get('vision_image', 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=800');
        $heroVideo = Setting::get('hero_video', '');
        $heroVideoEnabled = Setting::get('hero_video_enabled', '0');
        $heroFixed = Setting::get('hero_fixed', '0');
        $stat1Num = Setting::get('stat1_num', '+12');
        $stat1Text = Setting::get('stat1_text', 'Años abasteciendo al sector salud');
        $stat2Num = Setting::get('stat2_num', '+850');
        $stat2Text = Setting::get('stat2_text', 'Equipos instalados en el país');
        $stat3Num = Setting::get('stat3_num', '24');
        $stat3Text = Setting::get('stat3_text', 'Regiones con cobertura de entrega');
        $stat4Num = Setting::get('stat4_num', '48 h');
        $stat4Text = Setting::get('stat4_text', 'Respuesta promedio a cotizaciones');
        $colorTheme = Setting::get('color_theme', 'teal');
        $heroTextColor = Setting::get('hero_text_color', '#ffffff');
        $heroAccentColor = Setting::get('hero_accent_color', '#14b8a6');
        $heroFeature1 = Setting::get('hero_feature1', 'REGISTRO SANITARIO');
        $heroFeature2 = Setting::get('hero_feature2', 'GARANTÍA 12 MESES');
        $heroFeature3 = Setting::get('hero_feature3', 'COBERTURA NACIONAL');
        $heroTitle = Setting::get('hero_title', 'La mejor tecnología<br><span>al servicio de la</span><br>salud');
        $heroDescription = Setting::get('hero_description', 'Somos proveedores de equipos médicos, accesorios, repuestos, mobiliario y ambulancias para clínicas, hospitales y consultorios de todo el Perú.');
        $heroBtn1 = Setting::get('hero_btn1', 'SOLICITAR COTIZACIÓN →');
        $heroBtn2 = Setting::get('hero_btn2', 'Ver catálogo');
        $heroTextColor = Setting::get('hero_text_color', '#ffffff');
        $heroAccentColor = Setting::get('hero_accent_color', '#14b8a6');
        $heroTitleColor = Setting::get('hero_title_color', '#ffffff');
        $heroDescColor = Setting::get('hero_desc_color', '#ffffff');
        $heroBtn1Color = Setting::get('hero_btn1_color', '#ffffff');
        $heroBtn2Color = Setting::get('hero_btn2_color', '#14b8a6');
        $heroFeature1Color = Setting::get('hero_feature1_color', '#ffffff');
        $heroFeature2Color = Setting::get('hero_feature2_color', '#ffffff');
        $heroFeature3Color = Setting::get('hero_feature3_color', '#ffffff');

        return view('home', compact(
            'products', 'services', 'banners', 'gallery', 'brands', 'categories', 'videos',
            'siteTitle', 'phone', 'email',
            'facebook', 'instagram', 'whatsapp', 'linkedin', 'mapEmbed',
            'facebookEnabled', 'instagramEnabled', 'whatsappEnabled', 'linkedinEnabled',
            'address', 'schedule', 'footerText', 'locationText',
            'parallaxEnabled', 'parallaxIntensity', 'zoomEnabled',
            'countersEnabled', 'scrollAnimEnabled', 'carouselSpeed',
            'missionTitle', 'missionText', 'missionImage',
            'visionTitle', 'visionText', 'visionImage',
            'heroVideo', 'heroVideoEnabled', 'heroFixed',
            'stat1Num', 'stat1Text', 'stat2Num', 'stat2Text',
            'stat3Num', 'stat3Text', 'stat4Num', 'stat4Text',
            'colorTheme',
            'heroTextColor', 'heroAccentColor',
            'heroFeature1', 'heroFeature2', 'heroFeature3',
            'heroTitle', 'heroDescription', 'heroBtn1', 'heroBtn2',
            'heroTitleColor', 'heroDescColor', 'heroBtn1Color', 'heroBtn2Color',
            'heroFeature1Color', 'heroFeature2Color', 'heroFeature3Color'
        ));
    }
}
