<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('id','desc')->paginate();
         return view('admin.categorias.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
        'name' => 'required|unique:categories,name',
        'slug' => 'required|unique:categories,slug',
        'description' => 'nullable|string',
        'image_path' => 'nullable|image',
        'is_active' => 'boolean',
    ]);

    if ($request->hasFile('image_path')) {
        $data['image_path'] = $request->file('image_path')->store('categories', 'public');
    }

    Category::create($data);

    return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categorias.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
{
    $data = $request->validate([
        'name' => 'required|unique:categories,name,' . $category->id,
        'slug' => 'required|unique:categories,slug,' . $category->id,
        'description' => 'nullable|string',
        'image_path' => 'nullable|image',
        'is_active' => 'boolean',
    ]);

    // Si hay nueva imagen
    if ($request->hasFile('image_path')) {
        // Eliminar imagen anterior si existe
        if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
            Storage::disk('public')->delete($category->image_path);
        }

        // Guardar la nueva imagen
        $data['image_path'] = $request->file('image_path')->store('categories', 'public');
    }

    $category->update($data);

    return redirect()->route('admin.categories.index')->with('success', 'Categoría actualizada exitosamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Opcional: borrar imagen si existe
    if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
        Storage::disk('public')->delete($category->image_path);
    }

    $category->delete();

    return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
