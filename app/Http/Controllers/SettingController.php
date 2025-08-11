<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $setting = Setting::first(); // Solo habrá uno
    return view('admin.configuracion.index', compact('setting'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Setting $setting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setting $setting)
    {
        $setting = Setting::firstOrCreate([]);

        return view('admin.configuracion.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Setting $setting)
    {
        $setting = Setting::firstOrCreate([]);

       $validated = $request->validate([
    'site_name' => 'required|string|max:255',
    'domain' => 'required|string|max:255',
    'email' => 'required|email|max:255',
    'phone' => 'required|string|max:255',
    'address' => 'required|string|max:255',
    'color_one' => 'nullable|string',
    'color_two' => 'nullable|string',
    'color_tree' => 'nullable|string',
    'color_four' => 'nullable|string',
    'color_five' => 'nullable|string',
    'color_six' => 'nullable|string',
    'color_seven' => 'nullable|string',
    'social_links' => 'nullable|array',
    'social_links.facebook' => 'nullable|url',
    'social_links.instagram' => 'nullable|url',
    'social_links.twitter' => 'nullable|url',
    'social_links.youtube' => 'nullable|url',
    'logo_path' => 'image|mimes:jpg,jpeg,png,svg,webp|max:2048',
    
]);


        // Manejo del logo
        if ($request->hasFile('logo_path')) {
            // Borra el anterior si existe
            if ($setting->logo_path && Storage::disk('public')->exists($setting->logo_path)) {
                Storage::disk('public')->delete($setting->logo_path);
            }

            $validated['logo_path'] = $request->file('logo_path')->store('logos', 'public');
        }

        // Guardar enlaces sociales como JSON
        $setting->update([
            'site_name' => $validated['site_name'] ?? null,
            'domain' => $validated['domain'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'social_links' => $validated['social_links'] ?? [],
            'logo_path' => $validated['logo_path'] ?? $setting->logo_path,
            'color_one' => $validated['color_one'] ?? $setting->color_one,
    'color_two' => $validated['color_two'] ?? $setting->color_two,
    'color_tree' => $validated['color_three'] ?? $setting->color_three,
    'color_four' => $validated['color_four'] ?? $setting->color_four,
    'color_five' => $validated['color_five'] ?? $setting->color_five,
    'color_six' => $validated['color_six'] ?? $setting->color_six,
    'color_seven' => $validated['color_seven'] ?? $setting->color_seven,
        ]);

session()->flash('swal', [
    'title' => '¡Configuración actualizada!',
    'text' => 'Los datos del sitio web se han guardado correctamente.',
    'icon' => 'success',
    'timer' => 3000,
    'showConfirmButton' => false,
]);

        return redirect()->route('admin.configuracion.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setting $setting)
    {
        //
    }
}
