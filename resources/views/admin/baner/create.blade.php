<x-layouts.app>
    <div class="max-w-xl mx-auto">
        <div class="bg-white p-8 rounded-xl shadow-md border border-gray-200">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Crear Banner</h1>

            <form action="{{ route('admin.baner.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- TÍTULO --}}
                <div>
                    <label for="title" class="block font-semibold text-gray-700">Título</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 @error('title') border-red-500 @enderror">
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- SUBTÍTULO --}}
                <div>
                    <label for="subtitle" class="block font-semibold text-gray-700">Subtítulo</label>
                    <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle') }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 @error('subtitle') border-red-500 @enderror">
                    @error('subtitle')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="subtitle" class="block font-semibold text-gray-700">Nombre del boton</label>
                    <input type="text" name="name_button" id="subtitle" value="{{ old('name_button') }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 @error('name_button') border-red-500 @enderror">
                    @error('name_button')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
  {{-- LINK --}}
                <div>
                    <label for="link" class="block font-semibold text-gray-700">Link (URL)</label>
                    <input type="url" name="link" id="link" value="{{ old('link') }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 @error('link') border-red-500 @enderror">
                    @error('link')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                 <div>
                    <label for="subtitle" class="block font-semibold text-gray-700">Imagen de internet</label>
                    <input type="text" name="url_image" id="subtitle" value="{{ old('url_image') }}"
                        class="mt-1 w-full rounded-md border border-gray-300 bg-gray-50 text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 @error('url_image') border-red-500 @enderror">
                    @error('url_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                {{-- IMAGEN --}}
                <div>
                    <label for="image" class="block font-semibold text-gray-700">Imagen</label>
                    <input type="file" name="image" id="image"
                        class="mt-1 w-full bg-white border border-gray-300 text-gray-700 rounded-md shadow-sm file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('image') border-red-500 @enderror">
                    @error('image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

              

                {{-- ESTADO: ACTIVO/INACTIVO --}}
                <div>
                    <span class="block font-semibold text-gray-700 mb-2">Estado</span>
                    <div class="flex items-center space-x-6">
                        <label class="inline-flex items-center">
                            <input type="radio" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                class="text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-2 text-gray-700">Activo</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="radio" name="is_active" value="0" {{ old('is_active') == '0' ? 'checked' : '' }}
                                class="text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-2 text-gray-700">Inactivo</span>
                        </label>
                    </div>
                </div>

                {{-- BOTONES --}}
                <div class="pt-4">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md shadow">
                        Guardar
                    </button>
                    <a href="{{ route('admin.baner.index') }}"
                        class="ml-4 text-gray-600 hover:text-gray-900">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
