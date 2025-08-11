<x-layouts.app>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Crear Servicio</h1>

        <form action="{{ route('admin.servicios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded-lg shadow-md">
            @csrf

            <div>
                <label for="category_id" class="block text-gray-700 font-semibold mb-1">Categoría</label>
                <select name="category_id" id="category_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                    <option value="">-- Selecciona una categoría --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-gray-700 font-semibold mb-1">Descripción</label>
                <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-gray-700 font-semibold mb-1">Imagen (subir archivo)</label>
                <input type="file" name="image" id="image" accept="image/*" class="w-full text-gray-800">
                @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="url_image" class="block text-gray-700 font-semibold mb-1">Imagen desde URL</label>
                <input type="url" name="url_image" id="url_image" value="{{ old('url_image') }}" placeholder="https://ejemplo.com/imagen.jpg" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('url_image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

          <div>
    <label for="icon" class="block text-gray-700 font-semibold mb-1">Icono</label>
    <select id="icon" name="icon" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800">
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
                // 58 more icons for total 100:
                'fa-solid fa-apple-alt' => 'Apple Alt',
                'fa-solid fa-archive' => 'Archive',
                'fa-solid fa-award' => 'Award',
                'fa-solid fa-balance-scale' => 'Balance Scale',
                'fa-solid fa-ban' => 'Ban',
                'fa-solid fa-battery-full' => 'Battery Full',
                'fa-solid fa-beer' => 'Beer',
                'fa-solid fa-bicycle' => 'Bicycle',
                'fa-solid fa-binoculars' => 'Binoculars',
                'fa-solid fa-birthday-cake' => 'Birthday Cake',
                'fa-solid fa-blender' => 'Blender',
                'fa-solid fa-bolt' => 'Bolt',
                'fa-solid fa-book' => 'Book',
                'fa-solid fa-bookmark' => 'Bookmark',
                'fa-solid fa-briefcase' => 'Briefcase',
                'fa-solid fa-bug' => 'Bug',
                'fa-solid fa-building' => 'Building',
                'fa-solid fa-bullhorn' => 'Bullhorn',
                'fa-solid fa-bus' => 'Bus',
                'fa-solid fa-calculator' => 'Calculator',
                'fa-solid fa-calendar' => 'Calendar',
                'fa-solid fa-camera-retro' => 'Camera Retro',
                'fa-solid fa-capsules' => 'Capsules',
                'fa-solid fa-carrot' => 'Carrot',
                'fa-solid fa-chalkboard' => 'Chalkboard',
                'fa-solid fa-chart-bar' => 'Chart Bar',
                'fa-solid fa-check' => 'Check',
                'fa-solid fa-chess' => 'Chess',
                'fa-solid fa-clipboard' => 'Clipboard',
                'fa-solid fa-clock' => 'Clock',
                'fa-solid fa-clone' => 'Clone',
                'fa-solid fa-cloud-download-alt' => 'Cloud Download Alt',
                'fa-solid fa-cloud-upload-alt' => 'Cloud Upload Alt',
                'fa-solid fa-coffee' => 'Coffee',
                'fa-solid fa-cog' => 'Cog',
                'fa-solid fa-coins' => 'Coins',
                'fa-solid fa-columns' => 'Columns',
                'fa-solid fa-comment' => 'Comment',
                'fa-solid fa-compass' => 'Compass',
                'fa-solid fa-copy' => 'Copy',
                'fa-solid fa-couch' => 'Couch',
                'fa-solid fa-credit-card' => 'Credit Card',
                'fa-solid fa-crop' => 'Crop',
                'fa-solid fa-cube' => 'Cube',
                'fa-solid fa-database' => 'Database',
                'fa-solid fa-dharmachakra' => 'Dharmachakra',
                'fa-solid fa-diagnoses' => 'Diagnoses',
                'fa-solid fa-dice' => 'Dice',
                'fa-solid fa-diploma' => 'Diploma',
                'fa-solid fa-draw-polygon' => 'Draw Polygon',
                'fa-solid fa-dragon' => 'Dragon',
                'fa-solid fa-drum' => 'Drum',
                'fa-solid fa-dumpster' => 'Dumpster',
                'fa-solid fa-dumbbell' => 'Dumbbell',
                'fa-solid fa-edit' => 'Edit',
                'fa-solid fa-egg' => 'Egg',
                'fa-solid fa-eject' => 'Eject',
                'fa-solid fa-ellipsis-h' => 'Ellipsis Horizontal',
                'fa-solid fa-envelope-open' => 'Envelope Open',
                'fa-solid fa-eraser' => 'Eraser',
                'fa-solid fa-ethernet' => 'Ethernet',
                'fa-solid fa-euro-sign' => 'Euro Sign',
                'fa-solid fa-exchange-alt' => 'Exchange Alt',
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
                <input type="text" name="name_button" id="name_button" value="{{ old('name_button') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name_button')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="link" class="block text-gray-700 font-semibold mb-1">Enlace</label>
                <input type="url" name="link" id="link" value="{{ old('link') }}" placeholder="https://ejemplo.com" class="w-full border border-gray-300 rounded px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="is_active" class="inline-flex items-center text-gray-700 font-semibold">
                    <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', true)) class="mr-2">
                    Activo
                </label>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                Guardar
            </button>
        </form>
    </div>

    @if(session('swal'))
        <script>
            Swal.fire(@json(session('swal')));
        </script>
    @endif
</x-layouts.app>
