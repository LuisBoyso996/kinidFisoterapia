<x-layouts.app>
    <x-slot name="header">Editar Categoría</x-slot>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded shadow max-w-lg mx-auto">
        @csrf
        @method('PUT')

        {{-- Nombre --}}
        <div>
            <label for="name" class="block font-medium text-gray-700">Nombre</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $category->name) }}"
                class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-black"
                required
                autofocus
            >
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Slug --}}
        <div>
            <label for="slug" class="block font-medium text-gray-700">Slug</label>
            <input
                type="text"
                name="slug"
                id="slug"
                value="{{ old('slug', $category->slug) }}"
                class="mt-1 block w-full border border-gray-300 rounded-md p-2 bg-gray-100 text-black"
                readonly
                required
            >
            @error('slug')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Descripción --}}
        <div>
            <label for="description" class="block font-medium text-gray-700">Descripción</label>
            <textarea
                name="description"
                id="description"
                rows="4"
                class="mt-1 block w-full border border-gray-300 rounded-md p-2 text-black"
            >{{ old('description', $category->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Imagen --}}
        <div>
            <label class="block font-medium text-gray-700 mb-1">Imagen</label>

            <label for="image_path" 
                   class="inline-block cursor-pointer rounded border border-gray-300 px-4 py-2 bg-white hover:bg-gray-100 text-gray-700">
                Seleccionar imagen
            </label>
            <input
                type="file"
                name="image_path"
                id="image_path"
                accept="image/*"
                class="hidden"
                onchange="previewImage(event)"
            >

            {{-- Imagen actual --}}
            @if ($category->image_path)
                <div class="mt-2">
                    <p class="text-sm text-gray-600">Imagen actual:</p>
                    <img src="{{ asset('storage/' . $category->image_path) }}" class="w-32 h-32 object-cover rounded border border-gray-300">
                </div>
            @endif

            {{-- Vista previa nueva --}}
            <div id="preview-container" class="mt-2"></div>

            @error('image_path')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Estado (activo / inactivo) --}}
        <div class="mt-4">
            <span class="block font-medium text-gray-700 mb-1">Estado</span>

            <label class="inline-flex items-center mr-6">
                <input
                    type="radio"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                    class="form-radio text-green-600"
                >
                <span class="ml-2 text-black">Activo</span>
            </label>

            <label class="inline-flex items-center">
                <input
                    type="radio"
                    name="is_active"
                    value="0"
                    {{ old('is_active', $category->is_active) === 0 ? 'checked' : '' }}
                    class="form-radio text-red-600"
                >
                <span class="ml-2 text-black">Inactivo</span>
            </label>

            @error('is_active')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Botón --}}
        <div class="text-center pt-5">
            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
            >
                Actualizar Categoría
            </button>
        </div>
    </form>

    {{-- Slug automático y vista previa de imagen --}}
    <script>
        // Generar slug desde el nombre
        document.getElementById('name').addEventListener('input', function () {
            const slug = this.value.toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();
            document.getElementById('slug').value = slug;
        });

        // Mostrar vista previa de la imagen nueva
        function previewImage(event) {
            const previewContainer = document.getElementById('preview-container');
            previewContainer.innerHTML = '';

            const file = event.target.files[0];
            if (!file) return;

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.classList.add('w-32', 'h-32', 'object-cover', 'rounded', 'border', 'border-gray-300');
            img.onload = () => URL.revokeObjectURL(img.src);

            previewContainer.appendChild(img);
        }
    </script>
</x-layouts.app>
