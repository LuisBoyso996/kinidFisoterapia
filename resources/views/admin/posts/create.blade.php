<x-layouts.app>
    <x-slot name="header">Crear Post</x-slot>

    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded shadow max-w-3xl mx-auto">
        @csrf

        <div>
            <label for="title" class="block font-medium text-gray-700">Título</label>
            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title') }}"
                class="mt-1 w-full border border-gray-300 rounded p-2 text-black"
                required
                autofocus
            >
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        

        <div>
            <label for="slug" class="block font-medium text-gray-700">Slug</label>
            <input
                type="text"
                name="slug"
                id="slug"
                value="{{ old('slug') }}"
                class="mt-1 w-full border border-gray-300 rounded p-2 bg-gray-100 text-black"
                readonly
                required
            >
            @error('slug')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="category_id" class="block font-medium text-gray-700">Categoría</label>
            <select
                name="category_id"
                id="category_id"
                class="mt-1 w-full border border-gray-300 rounded p-2 text-black"
            >
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="excerpt" class="block font-medium text-gray-700">Resumen</label>
            <textarea
                name="excerpt"
                id="excerpt"
                rows="3"
                class="mt-1 w-full border border-gray-300 rounded p-2 text-black"
            >{{ old('excerpt') }}</textarea>
            @error('excerpt')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="content" class="block font-medium text-gray-700">Contenido</label>
            <textarea
                name="content"
                id="content"
                rows="6"
                class="mt-1 w-full border border-gray-300 rounded p-2 text-black"
            >{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
<div>
    <label for="url_image" class="block font-medium text-gray-700">Imagen de internet</label>
    <input
        type="text"
        name="url_image"
        id="url_image"   
        value="{{ old('url_image') }}"
        class="mt-1 w-full border border-gray-300 rounded p-2 text-black"
   
    >
    @error('url_image')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
        <div>
            <label for="image_path" class="block font-medium text-gray-700">Seleccionar imagen</label>
            <input
                type="file"
                name="image_path"
                id="image_path"
                accept="image/*"
                class="mt-1 block w-full text-black"
            >
            <img
                id="preview"
                class="mt-2 w-40 h-40 object-cover rounded hidden"
                alt="Preview imagen"
            >
            @error('image_path')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <span class="block font-medium text-gray-700">Estado</span>
            <label class="inline-flex items-center mr-4">
                <input
                    type="radio"
                    name="is_active"
                    value="1"
                    class="form-radio"
                    {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                >
                <span class="ml-2 text-black">Publicado</span>
            </label>
            <label class="inline-flex items-center">
                <input
                    type="radio"
                    name="is_active"
                    value="0"
                    class="form-radio"
                    {{ old('is_active') === '0' ? 'checked' : '' }}
                >
                <span class="ml-2 text-black">Borrador</span>
            </label>
        </div>

        <div>
            <button
                type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
            >
                Guardar
            </button>
        </div>
    </form>

    <script>
        document.getElementById('title').addEventListener('input', function () {
            const slug = this.value.toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Quita tildes
                .replace(/[^\w\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();
            document.getElementById('slug').value = slug;
        });

        document.getElementById('image_path').addEventListener('change', function (e) {
            const preview = document.getElementById('preview');
            const file = e.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
            }
        });
    </script>
</x-layouts.app>
