<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
   public function index()
{
    // Cargar posts con su categoría relacionada
    $posts = Post::with('category')->latest()->paginate(10);

    return view('admin.posts.index', compact('posts'));
}
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
    return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255|unique:posts',
            'slug' => 'required|unique:posts',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'image_path' => 'nullable|image',
            'url_image' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Validar que solo se envíe o imagen o url_image, no ambos
    if ($request->filled('url_image') && $request->hasFile('image_path')) {
        return back()
            ->withErrors(['image_path' => 'Solo puede subir una imagen o proporcionar una URL, no ambas.'])
            ->withInput();
    }

    if ($request->hasFile('image_path')) {
        $data['image_path'] = $request->file('image_path')->store('posts', 'public');
    }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post creado exitosamente.');
    }

    public function edit(Post $post)
    {
       $categories = Category::where('is_active', true)->orderBy('name')->get();
    return view('admin.posts.edit', compact('post', 'categories'));
    }

  public function update(Request $request, Post $post)
{
    $data = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'title' => 'required|string|max:255|unique:posts,title,' . $post->id,
        'slug' => 'required|unique:posts,slug,' . $post->id,
        'excerpt' => 'nullable|string',
        'content' => 'nullable|string',
        'image_path' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        'url_image' => 'nullable|string',
        'is_active' => 'boolean',
    ]);

    // Validar que no se envíen ambas: archivo e URL
    if ($request->filled('url_image') && $request->hasFile('image_path')) {
        return back()
            ->withErrors(['image_path' => 'Solo puede subir una imagen o proporcionar una URL, no ambas.'])
            ->withInput();
    }

    // Caso 1: Se sube una nueva imagen local
    if ($request->hasFile('image_path')) {
        // Eliminar imagen local anterior si existe
        if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
            Storage::disk('public')->delete($post->image_path);
        }

        // Guardar nueva imagen
        $data['image_path'] = $request->file('image_path')->store('posts', 'public');

        // Limpiar url_image si había
        $data['url_image'] = null;

    } elseif ($request->filled('url_image')) {
        // Caso 2: Se proporciona URL para la imagen

        // Eliminar imagen local anterior si existía
        if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
            Storage::disk('public')->delete($post->image_path);
        }

        // Guardar la URL y limpiar image_path
        $data['url_image'] = $request->input('url_image');
        $data['image_path'] = null;

    } else {
        // Caso 3: No se cambia ni imagen local ni URL, mantener valores actuales
        $data['image_path'] = $post->image_path;
        $data['url_image'] = $post->url_image;
    }

    $post->update($data);

    return redirect()->route('admin.posts.index')->with('success', 'Post actualizado correctamente.');
}


    public function destroy(Post $post)
    {
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return back()->with('success', 'Post eliminado.');
    }
}
