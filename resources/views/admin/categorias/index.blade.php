<x-layouts.app>
  <h1 class="text-2xl font-bold text-white-800 text-center">Lista de Categorias</h1>

    @if (session('success'))
        <div 
            x-data="{ show: true }" 
            x-init="setTimeout(() => show = false, 4000)" 
            x-show="show"
            class="mb-4 p-4 bg-green-100 text-green-700 rounded transition duration-500"
        >
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 pt-2">
        <a href="{{ route('admin.categories.create') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Nueva Categoría
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Imagen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <tr>
                        {{-- Imagen --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($category->image_path)
                                <img src="{{ asset('storage/' . $category->image_path) }}" class="w-16 h-16 object-cover rounded border">
                            @else
                                <span class="text-gray-400 text-sm">Sin imagen</span>
                            @endif
                        </td>

                        {{-- Nombre --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $category->name }}</td>

                        {{-- Slug --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $category->slug }}</td>

                        {{-- Estado --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if ($category->is_active)
                                <span class="text-green-600 font-semibold">Activo</span>
                            @else
                                <span class="text-red-600 font-semibold">Inactivo</span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 flex space-x-4">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Editar</a>

                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta categoría?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No se encontraron categorías.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</x-layouts.app>
