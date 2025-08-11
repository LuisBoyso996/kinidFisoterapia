<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $items = Service::with('category')->orderBy('id', 'desc')->paginate(10);
        return view('admin.servicios.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.servicios.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'url_image'   => 'nullable|url|max:255',
            'icon'        => 'nullable|string|max:255',
            'name_button' => 'nullable|string|max:255',
            'link'        => 'nullable|url|max:255',
            'is_active'   => 'required|boolean',
        ]);

        // Validar que solo se suba una imagen o una URL
        if ($request->hasFile('image') && $request->filled('url_image')) {
            return back()
                ->withErrors(['image' => 'Solo puede subir una imagen o proporcionar una URL, no ambas.'])
                ->withInput();
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('services', 'public');
        } else {
            $validated['url_image'] = $validated['url_image'] ?? null;
        }

        Service::create($validated);

        session()->flash('swal', [
            'title' => '¡Servicio creado!',
            'text'  => 'El servicio se ha guardado correctamente.',
            'icon'  => 'success',
            'timer' => 3000,
            'showConfirmButton' => false,
        ]);

        return redirect()->route('admin.servicios.index');
    }

    public function edit(Service $servicio)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.servicios.edit', compact('servicio', 'categories'));
    }

    public function update(Request $request, Service $servicio)
{
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        'url_image'   => 'nullable|url|max:255',
        'icon'        => 'nullable|string|max:255',
        'name_button' => 'nullable|string|max:255',
        'link'        => 'nullable|url|max:255',
        'is_active'   => 'required|boolean',
    ]);

    // Validar que solo se suba una imagen o una URL, no ambas
    if ($request->hasFile('image') && $request->filled('url_image')) {
        return back()
            ->withErrors(['image' => 'Solo puede subir una imagen o proporcionar una URL, no ambas.'])
            ->withInput();
    }

    if ($request->hasFile('image')) {
        // Eliminar imagen local previa si existe
        if ($servicio->image_path && Storage::disk('public')->exists($servicio->image_path)) {
            Storage::disk('public')->delete($servicio->image_path);
        }

        // Guardar nueva imagen y limpiar url_image
        $validated['image_path'] = $request->file('image')->store('services', 'public');
        $validated['url_image'] = null;

    } elseif ($request->filled('url_image')) {
        // Si cambia a URL, eliminar imagen local previa si existe
        if ($servicio->image_path && Storage::disk('public')->exists($servicio->image_path)) {
            Storage::disk('public')->delete($servicio->image_path);
        }

        // Guardar la URL y limpiar image_path
        $validated['url_image'] = $request->input('url_image');
        $validated['image_path'] = null;

    } else {
        // Mantener los valores actuales si no cambia ni imagen ni url
        $validated['image_path'] = $servicio->image_path;
        $validated['url_image'] = $servicio->url_image;
    }

    $servicio->update($validated);

    session()->flash('swal', [
        'title' => '¡Servicio actualizado!',
        'text'  => 'Los cambios se han guardado correctamente.',
        'icon'  => 'success',
        'timer' => 3000,
        'showConfirmButton' => false,
    ]);

    return redirect()->route('admin.servicios.index');
}


    public function destroy(Service $servicio)
    {
        if ($servicio->image_path && Storage::disk('public')->exists($servicio->image_path)) {
            Storage::disk('public')->delete($servicio->image_path);
        }

        $servicio->delete();

        session()->flash('swal', [
            'title' => '¡Servicio eliminado!',
            'text'  => 'El servicio fue eliminado correctamente.',
            'icon'  => 'success',
            'timer' => 3000,
            'showConfirmButton' => false,
        ]);

        return redirect()->route('admin.servicios.index');
    }
}
