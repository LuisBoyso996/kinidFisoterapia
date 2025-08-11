{{-- resources/views/about-us/edit.blade.php --}}
<x-layouts.app>
    <h1 class="text-2xl font-bold mb-6">Editar Nosotros</h1>

    @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.nosotros.update', $nosotro->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Título</label>
            <input type="text" name="title" value="{{ old('title', $nosotro->title) }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Descripción</label>
            <textarea name="description" rows="5" class="w-full border rounded px-3 py-2">{{ old('description', $nosotro->description) }}</textarea>
        </div>
 <div>
            <label class="block font-semibold mb-1">Imagen de internet</label>
            <input type="text" name="url_image" value="{{ old('url_image', $nosotro->url_image) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        

        <div>
            <label class="block font-semibold mb-1">Imagen</label>
            @if($nosotro->image_path)
                <img src="{{ $nosotro->image_url }}" class="h-20 mb-2 rounded">
            @endif
            <input type="file" name="image_path" accept="image/*" class="w-full border rounded px-3 py-2">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $nosotro->is_active) ? 'checked' : '' }}>
            <label>Activo</label>
        </div>

        <div>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Actualizar</button>
            <a href="{{ route('admin.nosotros.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
</x-layouts.app>
