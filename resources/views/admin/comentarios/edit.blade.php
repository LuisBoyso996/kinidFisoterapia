{{-- resources/views/comentarios/edit.blade.php --}}
<x-layouts.app>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-white-800 mb-6">Editar Comentario</h1>

        <form action="{{ route('admin.comentarios.update', $comentario) }}" method="POST" class="space-y-6 bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div>
                <label for="name" class="block font-medium text-gray-700">Nombre</label>
                <input type="text" name="name" id="name" value="{{ old('name', $comentario->name) }}"
                       class="mt-1 block w-full border-gray-300 text-black rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Comentario --}}
            <div>
                <label for="comentario" class="block font-medium text-gray-700">Comentario</label>
                <textarea name="comment" id="comentario" rows="4"
                          class="mt-1 block w-full text-black border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('comment', $comentario->comment) }}</textarea>
                @error('comentario')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Activo --}}
<div class="flex items-center space-x-6">
    <label class="inline-flex items-center">
        <input type="radio" name="is_active" value="1" 
            {{ old('is_active', $comentario->is_active) == 1 ? 'checked' : '' }}
            class="form-radio h-4 w-4 text-black-600 border-gray-300">
        <span class="ml-2 text-sm text-gray-700">Activo</span>
    </label>
    <label class="inline-flex items-center">
        <input type="radio" name="is_active" value="0" 
            {{ old('is_active', $comentario->is_active) == 0 ? 'checked' : '' }}
            class="form-radio h-4 w-4 text-black-600 border-gray-300">
        <span class="ml-2 text-sm text-gray-700">Inactivo</span>
    </label>
</div>

            <div class="flex justify-end">
                <a href="{{ route('admin.comentarios.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 mr-2">Cancelar</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar</button>
            </div>
        </form>
    </div>
</x-layouts.app>
