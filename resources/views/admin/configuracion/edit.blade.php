
<x-layouts.app>
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-2xl font-bold text-center text-white-800 mb-6">Editar Configuración del Sitio Web</h1>

        <form action="{{ route('admin.configuracion.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-6 border border-gray-200">
            @csrf
            @method('PUT')

            {{-- Nombre del sitio --}}
            <div>
                <label for="site_name" class="block text-sm font-medium text-gray-700">Nombre del sitio</label>
                <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $setting->site_name) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Dominio --}}
            <div>
                <label for="domain" class="block text-sm font-medium text-gray-700">Dominio</label>
                <input type="text" id="domain" name="domain" value="{{ old('domain', $setting->domain) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
            </div>

            {{-- Correo electrónico --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email', $setting->email) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
            </div>

            {{-- Teléfono --}}
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $setting->phone) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
            </div>

            {{-- Dirección --}}
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Dirección</label>
                <input type="text" id="address" name="address" value="{{ old('address', $setting->address) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
            </div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Colores del sitio</label>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div>
            <label for="color_one" class="text-sm text-gray-700">Color 1</label>
            <input type="color" id="color_one" name="color_one" value="{{ old('color_one', $setting->color_one) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="color_two" class="text-sm text-gray-700">Color 2</label>
            <input type="color" id="color_two" name="color_two" value="{{ old('color_two', $setting->color_two) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="color_three" class="text-sm text-gray-700">Color 3</label>
            <input type="color" id="color_three" name="color_three" value="{{ old('color_three', $setting->color_three) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="color_four" class="text-sm text-gray-700">Color 4</label>
            <input type="color" id="color_four" name="color_four" value="{{ old('color_four', $setting->color_four) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="color_five" class="text-sm text-gray-700">Color 5</label>
            <input type="color" id="color_five" name="color_five" value="{{ old('color_five', $setting->color_five) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="color_six" class="text-sm text-gray-700">Color 6</label>
            <input type="color" id="color_six" name="color_six" value="{{ old('color_six', $setting->color_six) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="color_seven" class="text-sm text-gray-700">Color 7</label>
            <input type="color" id="color_seven" name="color_seven" value="{{ old('color_seven', $setting->color_seven) }}"
                class="mt-1 block w-full h-10 rounded-md border border-gray-300 shadow-sm">
        </div>
    </div>
</div>
            {{-- Redes Sociales --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Redes Sociales</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @php $social = $setting->social_links ?? []; @endphp

                    <div>
                        <label for="facebook" class="text-sm text-gray-700">Facebook</label>
                        <input type="text" name="social_links[facebook]" id="facebook"
                            value="{{ old('social_links.facebook', $social['facebook'] ?? '') }}"
                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
                    </div>

                    <div>
                        <label for="instagram" class="text-sm text-gray-700">Instagram</label>
                        <input type="text" name="social_links[instagram]" id="instagram"
                            value="{{ old('social_links.instagram', $social['instagram'] ?? '') }}"
                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
                    </div>

                    <div>
                        <label for="twitter" class="text-sm text-gray-700">Twitter</label>
                        <input type="text" name="social_links[twitter]" id="twitter"
                            value="{{ old('social_links.twitter', $social['twitter'] ?? '') }}"
                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
                    </div>

                    <div>
                        <label for="youtube" class="text-sm text-gray-700">YouTube</label>
                        <input type="text" name="social_links[youtube]" id="youtube"
                            value="{{ old('social_links.youtube', $social['youtube'] ?? '') }}"
                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-gray-900 shadow-sm">
                    </div>
                </div>
            </div>

            {{-- Logo --}}
            <div>
                <label for="logo_path" class="block text-sm font-medium text-gray-700">Logo</label>
                <input type="file" name="logo_path" id="logo_path"
                    class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md">
                @if($setting->logo_path)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="Logo" class="h-16">
                    </div>
                @endif
            </div>

            {{-- Botón Guardar --}}
            <div>
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md">
                    Guardar Configuración
                </button>
            </div>
        </form>
    </div>

    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: '¡Ups!',
            html: `
                <ul style="text-align: left;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            `
        });
    </script>
    @endif
</x-layouts.app>
