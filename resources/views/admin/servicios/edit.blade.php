<x-layouts.app>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Editar Servicio</h1>

        <form action="{{ route('admin.servicios.update', $servicio) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded-lg shadow-md">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="block text-gray-700 font-semibold mb-1">Categoría</label>
                <select name="category_id" id="category_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                    <option value="">-- Selecciona una categoría --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $servicio->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-gray-700 font-semibold mb-1">Descripción</label>
                <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $servicio->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Imagen actual</label>
                @if($servicio->url_image)
                    <img src="{{ $servicio->url_image }}" alt="Imagen URL" class="h-20 w-20 object-cover rounded mb-3">
                @elseif($servicio->image_path)
                    <img src="{{ asset('storage/'.$servicio->image_path) }}" alt="Imagen local" class="h-20 w-20 object-cover rounded mb-3">
                @else
                    <p class="text-gray-500 italic">Sin imagen</p>
                @endif
            </div>

            <div>
                <label for="image" class="block text-gray-700 font-semibold mb-1">Cambiar imagen (subir archivo)</label>
                <input type="file" name="image" id="image" accept="image/*" class="w-full text-gray-800">
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="url_image" class="block text-gray-700 font-semibold mb-1">Cambiar imagen desde URL</label>
                <input type="url" name="url_image" id="url_image" value="{{ old('url_image', $servicio->url_image) }}" placeholder="https://ejemplo.com/imagen.jpg" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('url_image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="icon" class="block text-gray-700 font-semibold mb-1">Icono</label>
                <select id="icon" name="icon" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Selecciona un icono --</option>
                    @php
                        $icons = [
                            'fa-solid fa-house' => 'House',
                            'fa-solid fa-car' => 'Car',
                            'fa-solid fa-cog' => 'Cog',
                            'fa-solid fa-heart' => 'Heart',
                            'fa-solid fa-star' => 'Star',
                            'fa-solid fa-user' => 'User',
                            'fa-solid fa-envelope' => 'Envelope',
                            'fa-solid fa-bell' => 'Bell',
                            'fa-solid fa-camera' => 'Camera',
                            'fa-solid fa-cloud' => 'Cloud',
                            'fa-solid fa-comments' => 'Comments',
                            'fa-solid fa-database' => 'Database',
                            'fa-solid fa-download' => 'Download',
                            'fa-solid fa-edit' => 'Edit',
                            'fa-solid fa-globe' => 'Globe',
                            'fa-solid fa-headphones' => 'Headphones',
                            'fa-solid fa-home' => 'Home',
                            'fa-solid fa-key' => 'Key',
                            'fa-solid fa-lightbulb' => 'Lightbulb',
                            'fa-solid fa-lock' => 'Lock',
                            'fa-solid fa-map' => 'Map',
                            'fa-solid fa-microphone' => 'Microphone',
                            'fa-solid fa-mobile' => 'Mobile',
                            'fa-solid fa-music' => 'Music',
                            'fa-solid fa-paperclip' => 'Paperclip',
                            'fa-solid fa-phone' => 'Phone',
                            'fa-solid fa-plane' => 'Plane',
                            'fa-solid fa-print' => 'Print',
                            'fa-solid fa-question' => 'Question',
                            'fa-solid fa-search' => 'Search',
                            'fa-solid fa-shield' => 'Shield',
                            'fa-solid fa-shopping-cart' => 'Shopping Cart',
                            'fa-solid fa-star-half' => 'Star Half',
                            'fa-solid fa-sync' => 'Sync',
                            'fa-solid fa-tag' => 'Tag',
                            'fa-solid fa-thumbs-up' => 'Thumbs Up',
                            'fa-solid fa-trash' => 'Trash',
                            'fa-solid fa-upload' => 'Upload',
                            'fa-solid fa-user-circle' => 'User Circle',
                            'fa-solid fa-video' => 'Video',
                            'fa-solid fa-wifi' => 'WiFi',
                            'fa-solid fa-wrench' => 'Wrench',
                            // Más iconos...
                        ];
                    @endphp

                    @foreach($icons as $class => $label)
                        <option value="{{ $class }}" @selected(old('icon', $servicio->icon ?? '') == $class) data-icon="{{ $class }}">
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('icon')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name_button" class="block text-gray-700 font-semibold mb-1">Nombre Botón</label>
                <input type="text" name="name_button" id="name_button" value="{{ old('name_button', $servicio->name_button) }}" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name_button')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="link" class="block text-gray-700 font-semibold mb-1">Enlace</label>
                <input type="url" name="link" id="link" value="{{ old('link', $servicio->link) }}" placeholder="https://ejemplo.com" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="is_active" class="inline-flex items-center text-gray-700 font-semibold">
                    <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $servicio->is_active)) class="mr-2">
                    Activo
                </label>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                Actualizar
            </button>
        </form>
    </div>

    @if(session('swal'))
        <script>
            Swal.fire(@json(session('swal')));
        </script>
    @endif
</x-layouts.app>
