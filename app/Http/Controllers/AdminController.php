<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Video;
use App\Models\Role;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        $services = Service::orderBy('id', 'desc')->get();
        $banners = Banner::orderBy('order')->get();
        $gallery = Gallery::orderBy('order')->get();
        $brands = Brand::orderBy('order')->get();
        $categories = Category::orderBy('order')->get();
        $videos = Video::orderBy('order')->get();
        $roles = Role::all();
        $users = User::with('role')->get();
        return view('admin.index', compact('products', 'services', 'banners', 'gallery', 'brands', 'categories', 'videos', 'roles', 'users'));
    }

    public function saveProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'image' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:5',
        ]);
        $data['active'] = $request->has('active');
        $data['currency'] = $data['currency'] ?? '$';

        if ($request->product_id) {
            Product::findOrFail($request->product_id)->update($data);
        } else {
            Product::create($data);
        }

        return back()->with('success', 'Producto guardado');
    }

    public function deleteProduct($id)
    {
        Product::destroy($id);
        return back()->with('success', 'Producto eliminado');
    }

    public function saveService(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);
        $data['active'] = $request->has('active');
        $data['icon'] = $data['icon'] ?: 'shield';

        if ($request->service_id) {
            Service::findOrFail($request->service_id)->update($data);
        } else {
            Service::create($data);
        }

        return back()->with('success', 'Servicio guardado');
    }

    public function deleteService($id)
    {
        Service::destroy($id);
        return back()->with('success', 'Servicio eliminado');
    }

    public function saveBanner(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'image' => 'required|string',
            'button_text' => 'nullable|string',
            'button_link' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);
        $data['active'] = $request->has('active');
        $data['order'] = $data['order'] ?? 0;

        if ($request->banner_id) {
            Banner::findOrFail($request->banner_id)->update($data);
        } else {
            Banner::create($data);
        }

        return back()->with('success', 'Banner guardado');
    }

    public function deleteBanner($id)
    {
        Banner::destroy($id);
        return back()->with('success', 'Banner eliminado');
    }

    public function saveGallery(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|string',
            'category' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);
        $data['active'] = $request->has('active');
        $data['order'] = $data['order'] ?? 0;

        if ($request->gallery_id) {
            Gallery::findOrFail($request->gallery_id)->update($data);
        } else {
            Gallery::create($data);
        }

        return back()->with('success', 'Imagen de galería guardada');
    }

    public function uploadGallery(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|max:10240',
        ]);

        $count = 0;
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $count . '_' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.jpg';
                $path = public_path('uploads/gallery/' . $filename);
                
                $this->compressImage($file->getRealPath(), $path, 80);
                
                Gallery::create([
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'image' => '/uploads/gallery/' . $filename,
                    'active' => true,
                    'order' => $count,
                ]);
                $count++;
            }
        }

        return back()->with('success', $count . ' imágenes subidas y comprimidas');
    }

    private function compressImage($source, $destination, $quality = 80)
    {
        $info = getimagesize($source);
        if (!$info) return false;

        switch ($info['mime']) {
            case 'image/jpeg':
                $image = \imagecreatefromjpeg($source);
                break;
            case 'image/png':
                $image = \imagecreatefrompng($source);
                break;
            case 'image/webp':
                $image = \imagecreatefromwebp($source);
                break;
            case 'image/gif':
                $image = \imagecreatefromgif($source);
                break;
            default:
                return false;
        }

        // Redimensionar si es muy grande
        $maxWidth = 1600;
        $width = \imagesx($image);
        $height = \imagesy($image);
        
        if ($width > $maxWidth) {
            $newHeight = (int)($height * $maxWidth / $width);
            $resized = \imagecreatetruecolor($maxWidth, $newHeight);
            \imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
            \imagedestroy($image);
            $image = $resized;
        }

        \imagejpeg($image, $destination, $quality);
        \imagedestroy($image);
        return true;
    }

    public function deleteGallery($id)
    {
        Gallery::destroy($id);
        return back()->with('success', 'Imagen eliminada');
    }

    public function saveBrand(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);
        $data['active'] = $request->has('active');
        $data['order'] = $data['order'] ?? 0;

        // Si sube un archivo, usarlo como logo
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $ext = strtolower($file->getClientOriginalExtension()) ?: 'png';
            $filename = time() . '_logo_' . \Illuminate\Support\Str::slug($data['name']) . '.' . $ext;
            $file->move(public_path('uploads/gallery'), $filename);
            $data['logo'] = '/uploads/gallery/' . $filename;
        }

        if ($request->brand_id) {
            Brand::findOrFail($request->brand_id)->update($data);
        } else {
            Brand::create($data);
        }

        return back()->with('success', 'Marca guardada');
    }

    private function compressImagePng($source, $destination)
    {
        $info = \getimagesize($source);
        if (!$info) return false;

        switch ($info['mime']) {
            case 'image/jpeg':
                $src = \imagecreatefromjpeg($source);
                break;
            case 'image/png':
                $src = \imagecreatefrompng($source);
                break;
            case 'image/webp':
                $src = \imagecreatefromwebp($source);
                break;
            case 'image/gif':
                $src = \imagecreatefromgif($source);
                break;
            default:
                return false;
        }

        $width = \imagesx($src);
        $height = \imagesy($src);
        
        // Crear imagen con transparencia
        $image = \imagecreatetruecolor($width, $height);
        \imagealphablending($image, false);
        \imagesavealpha($image, true);
        $transparent = \imagecolorallocatealpha($image, 0, 0, 0, 127);
        \imagefilledrectangle($image, 0, 0, $width, $height, $transparent);
        \imagecopy($image, $src, 0, 0, 0, 0, $width, $height);
        
        \imagepng($image, $destination, 6);
        \imagedestroy($src);
        \imagedestroy($image);
        return true;
    }

    public function saveVideo(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'url' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);
        $data['active'] = $request->has('active');
        $data['order'] = $data['order'] ?? 0;

        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['url'] = '/uploads/' . $filename;
        }

        if (empty($data['url'])) {
            return back()->with('error', 'Debes subir un video o ingresar una URL');
        }

        if ($request->video_id) {
            Video::findOrFail($request->video_id)->update($data);
        } else {
            Video::create($data);
        }

        return back()->with('success', 'Video guardado');
    }

    public function deleteVideo($id)
    {
        Video::destroy($id);
        return back()->with('success', 'Video eliminado');
    }

    public function deleteBrand($id)
    {
        Brand::destroy($id);
        return back()->with('success', 'Marca eliminada');
    }

    public function saveCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|integer',
            'order' => 'nullable|integer',
        ]);
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        $data['active'] = $request->has('active');
        $data['order'] = $data['order'] ?? 0;
        $data['parent_id'] = $data['parent_id'] ?: null;

        if ($request->category_id) {
            Category::findOrFail($request->category_id)->update($data);
        } else {
            Category::create($data);
        }

        return back()->with('success', 'Categoría guardada');
    }

    public function deleteCategory($id)
    {
        Category::destroy($id);
        return back()->with('success', 'Categoría eliminada');
    }

    public function saveUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role_id' => 'nullable|integer',
            'password' => 'nullable|string|min:6',
        ]);

        if ($request->user_id) {
            $user = User::findOrFail($request->user_id);
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->role_id = $data['role_id'] ?: null;
            if (!empty($data['password'])) {
                $user->password = bcrypt($data['password']);
            }
            $user->save();
        } else {
            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role_id' => $data['role_id'] ?: null,
                'password' => bcrypt($data['password'] ?? 'admin123'),
            ]);
        }

        return back()->with('success', 'Usuario guardado');
    }

    public function deleteUser($id)
    {
        if (User::count() > 1) {
            User::destroy($id);
        }
        return back()->with('success', 'Usuario eliminado');
    }

    public function saveSettings(Request $request)
    {
        $fields = [
            'site_title', 'phone', 'email', 'address', 'schedule', 'footer_text', 'location_text',
            'facebook', 'instagram', 'whatsapp', 'linkedin', 'map_embed',
            'facebook_enabled', 'instagram_enabled', 'whatsapp_enabled', 'linkedin_enabled',
            'parallax_enabled', 'parallax_intensity', 'zoom_enabled', 'carousel_speed',
            'counters_enabled', 'scroll_anim_enabled', 'slider_speed', 'slider_transition',
            'mission_title', 'mission_text', 'mission_image',
            'vision_title', 'vision_text', 'vision_image',
            'hero_video', 'hero_video_enabled', 'hero_fixed',
            'stat1_num', 'stat1_text', 'stat2_num', 'stat2_text',
            'stat3_num', 'stat3_text', 'stat4_num', 'stat4_text',
            'color_theme',
            'hero_text_color', 'hero_accent_color',
            'hero_feature1', 'hero_feature2', 'hero_feature3',
            'hero_title', 'hero_description', 'hero_btn1', 'hero_btn2',
            'hero_title_color', 'hero_desc_color', 'hero_btn1_color', 'hero_btn2_color',
            'hero_feature1_color', 'hero_feature2_color', 'hero_feature3_color'
        ];
        foreach ($fields as $field) {
            Setting::updateOrCreate(
                ['key' => $field],
                ['value' => $request->input($field, '')]
            );
        }
        return back()->with('success', 'Configuración guardada');
    }
}
