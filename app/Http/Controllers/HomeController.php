<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Post;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
      $config = Setting::first();
   $horarios = Schedule::where('is_active', 1)->get();
      $banners = Banner::where('is_active', 1)->get();;
      $nosotros = AboutUs::first();
    $services = Service::with('category')
                ->where('is_active', true)
                ->latest()
                ->take(3)
                ->get();
                $categories = Category::where('is_active', true)->orderBy('name')->get();

     $posts = Post::where('is_active', true)
                ->latest()
                ->take(3)
                ->get();

                  $commets = Comment::where('is_active', true)
                ->latest()
                ->take(3)
                ->get();
    
        return view('welcome',compact('config','horarios','banners','posts','nosotros','services','commets','categories'));
    }


public function store(Request $request)
{
    $data = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
       'phone' => ['required', 'digits:10'],
        'service' => 'required|string|max:255',
        'message' => 'nullable|string|max:1000',
    ]);

    Contact::create($data);

    $config = Setting::first();
    $whatsappNumber = preg_replace('/[^0-9]/', '', $config->phone ?? '');

    $text = "¡Hola! Me gustaría agendar una cita.\n"
          . "👤 Nombre: {$data['name']}\n"
          . "🛎️ Servicio: {$data['service']}\n"
          . "📝 Mensaje: " . ($data['message'] ?? 'Sin mensaje');

    $url = "https://wa.me/{$whatsappNumber}?text=" . urlencode($text);

    return response()->json(['url' => $url]);

}

public function showPost(Post $post)
{

  
   $config = Setting::first();
      $horarios = Schedule::all();
      $banners = Banner::all();
    return view('fronted.show', compact('post','config','horarios','banners'));
}

}
