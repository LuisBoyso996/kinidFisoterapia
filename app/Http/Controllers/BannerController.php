<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('id','desc')->paginate(10);
        return view('admin.baner.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.baner.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'nullable|string|max:150',
        'subtitle' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        'url_image' => 'nullable|url|max:255',
        'name_button' => 'nullable|max:255',
        'link' => 'nullable|url|max:255',
        'is_active' => 'required|boolean',
    ]);

    // Validar que solo venga imagen o url_image, no ambas
    if ($request->hasFile('image') && $request->filled('url_image')) {
        return back()
            ->withErrors(['image' => 'Solo puede subir una imagen o proporcionar una URL, no ambas.'])
            ->withInput();
    }

    if ($request->hasFile('image')) {
        $validated['image_path'] = $request->file('image')->store('banners', 'public');
    } else {
        // Si no hay imagen, asignar url_image (si existe)
        $validated['url_image'] = $validated['url_image'] ?? null;
    }

    Banner::create($validated);

    session()->flash('swal', [
        'title' => '¡Banner creado!',
        'text' => 'El banner se ha guardado correctamente.',
        'icon' => 'success',
        'timer' => 3000,
        'showConfirmButton' => false,
    ]);

    return redirect()->route('admin.baner.index');
}


    public function edit(Banner $baner)
    {
        return view('admin.baner.edit', compact('baner'));
    }

   
public function update(Request $request, Banner $baner)
{
    $validated = $request->validate([
        'title' => 'nullable|string|max:150',
        'subtitle' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        'url_image' => 'nullable|url|max:255',
        'name_button' => 'nullable|max:255',
        'link' => 'nullable|url|max:255',
        'is_active' => 'required|boolean',
    ]);

    // Validar que no vengan ambos, imagen y url_image juntos
    if ($request->hasFile('image') && $request->filled('url_image')) {
        return back()
            ->withErrors(['image' => 'Solo puede subir una imagen o proporcionar una URL, no ambas.'])
            ->withInput();
    }

    // Caso 1: El usuario sube una nueva imagen local
    if ($request->hasFile('image')) {
        // Si existía una imagen local anterior, eliminarla
        if ($baner->image_path && Storage::disk('public')->exists($baner->image_path)) {
            Storage::disk('public')->delete($baner->image_path);
        }

        // Guardar la nueva imagen
        $validated['image_path'] = $request->file('image')->store('banners', 'public');

        // Si había una URL guardada antes, limpiarla
        if ($baner->url_image) {
            $validated['url_image'] = null;
        }

    } elseif ($request->filled('url_image')) {
        // Caso 2: El usuario selecciona o cambia a URL de imagen

        // Si había imagen local antes, eliminarla
        if ($baner->image_path && Storage::disk('public')->exists($baner->image_path)) {
            Storage::disk('public')->delete($baner->image_path);
        }

        // Guardar la URL y limpiar image_path
        $validated['url_image'] = $request->input('url_image');
        $validated['image_path'] = null;

    } else {
        // Caso 3: No cambia ni imagen ni URL

        // Mantener los valores actuales
        $validated['image_path'] = $baner->image_path;
        $validated['url_image'] = $baner->url_image;
    }

    $baner->update($validated);

    session()->flash('swal', [
        'title' => '¡Banner actualizado!',
        'text' => 'Los cambios se han guardado correctamente.',
        'icon' => 'success',
        'timer' => 3000,
        'showConfirmButton' => false,
    ]);

    return redirect()->route('admin.baner.index');
}


    public function destroy(Banner $baner)
    {
        if ($baner->image_path && Storage::disk('public')->exists($baner->image_path)) {
            Storage::disk('public')->delete($baner->image_path);
        }
        $baner->delete();

        session()->flash('swal', [
            'title' => '¡Banner eliminado!',
            'text' => 'El banner fue eliminado correctamente.',
            'icon' => 'success',
            'timer' => 3000,
            'showConfirmButton' => false,
        ]);

        return redirect()->route('admin.baner.index');
    }
}
