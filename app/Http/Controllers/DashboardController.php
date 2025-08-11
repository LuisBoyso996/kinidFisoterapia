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
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
{
    $totalPosts = Post::count();
    $totalServices = Service::count();
   
    $totalCategories = Category::count();
    $totalComments = Comment::count();
    $totalContacts = Contact::count();
   
    $totalBanners= Banner ::count();
    $settings = Setting::first(); // o como guardes los settings
    $logoUrl = $settings->logo_path ? Storage::url($settings->logo_path) : null;
    // Si tienes otros datos, también los consultas aquí
    return view('dashboard', compact( 'totalPosts','logoUrl',
    'totalServices',
    'totalCategories',
    'totalComments',
    'totalContacts',
    'totalBanners'));
}
}
