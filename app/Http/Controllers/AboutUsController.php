<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    /**
     * Mostrar listado
     */
    public function index()
    {
        $aboutUs = AboutUs::latest()->get();
        return view('admin.nosotros.index', compact('aboutUs'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('admin.nosotros.create');
    }

    /**
     * Guardar nuevo registro
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url_image'  => 'nullable|string',
            'is_active'   => 'nullable|boolean',
        ]);

        // Manejo de imagen
        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')->store('nosotros', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        AboutUs::create($data);

        session()->flash('swal', [
            'title' => '¡Registro creado!',
            'text' => 'La sección fue agregada correctamente.',
            'icon' => 'success',
            'timer' => 3000,
            'showConfirmButton' => false,
        ]);

        return redirect()->route('admin.nosotros.index');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(AboutUs $nosotro)
    {
        return view('admin.nosotros.edit', compact('nosotro'));
    }

    /**
     * Actualizar registro existente
     */
  public function update(Request $request, AboutUs $nosotro)
{
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'image_path'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'url_image'   => 'nullable|string',
        'is_active'   => 'nullable|boolean',
    ]);

    // Validar que no se envíen ambas o ninguna (debe haber una)
    if ($request->filled('url_image') && $request->hasFile('image_path')) {
        return back()
            ->withErrors(['image_path' => 'Solo puedes subir una imagen o ingresar una URL, no ambos.'])
            ->withInput();
    }

    if (!$request->filled('url_image') && !$request->hasFile('image_path')) {
        return back()
            ->withErrors(['url_image' => 'Debes proporcionar una URL o subir una imagen.'])
            ->withInput();
    }

    if ($request->hasFile('image_path')) {
        // Si hay imagen nueva, eliminar la anterior si existe
        if ($nosotro->image_path && Storage::disk('public')->exists($nosotro->image_path)) {
            Storage::disk('public')->delete($nosotro->image_path);
        }

        $data['image_path'] = $request->file('image_path')->store('nosotros', 'public');
        $data['url_image'] = null; // limpiar url_image si hay imagen subida

    } elseif ($request->filled('url_image')) {
        // Si viene url_image, eliminar imagen local previa si existe
        if ($nosotro->image_path && Storage::disk('public')->exists($nosotro->image_path)) {
            Storage::disk('public')->delete($nosotro->image_path);
        }

        $data['url_image'] = $request->input('url_image');
        $data['image_path'] = null;

    } else {
        // Mantener valores actuales (por si acaso)
        $data['image_path'] = $nosotro->image_path;
        $data['url_image'] = $nosotro->url_image;
    }

    $data['is_active'] = $request->has('is_active');

    $nosotro->update($data);

    session()->flash('swal', [
        'title' => '¡Registro actualizado!',
        'text' => 'La sección fue actualizada correctamente.',
        'icon' => 'success',
        'timer' => 3000,
        'showConfirmButton' => false,
    ]);

    return redirect()->route('admin.nosotros.index');
}



    /**
     * Eliminar registro
     */
    public function destroy(AboutUs $nosotro)
    {
        if ($nosotro->image_path && Storage::disk('public')->exists($nosotro->image_path)) {
            Storage::disk('public')->delete($nosotro->image_path);
        }

        $nosotro->delete();

        session()->flash('swal', [
            'title' => '¡Registro eliminado!',
            'text' => 'La sección fue eliminada correctamente.',
            'icon' => 'success',
            'timer' => 3000,
            'showConfirmButton' => false,
        ]);

        return redirect()->route('admin.nosotros.index');
    }
}
