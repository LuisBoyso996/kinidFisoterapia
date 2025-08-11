<x-layouts.app>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="flex justify-center mb-6">
    <h1 class="text-2xl font-bold text-white-800">Lista de servicios</h1>
</div>

         @if(session('swal'))
            <script>
                Swal.fire({
                    title: "{{ session('swal.title') }}",
                    text: "{{ session('swal.text') }}",
                    icon: "{{ session('swal.icon') }}",
                    timer: {{ session('swal.timer') }},
                    showConfirmButton: {{ session('swal.showConfirmButton') ? 'true' : 'false' }},
                });
            </script>
        @endif

        <div class="mb-4">
            <a href="{{ route('admin.servicios.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Nuevo servicio
            </a>
        </div>

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Categoría</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Descripción</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Imagen/Icono</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Activo</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->category->name ?? 'Sin categoría' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($item->description, 50) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($item->url_image)
                                    <img src="{{ $item->url_image }}" alt="Imagen URL" class="h-12 w-12 object-cover rounded">
                                @elseif($item->image_path)
                                    <img src="{{ asset('storage/'.$item->image_path) }}" alt="Imagen local" class="h-12 w-12 object-cover rounded">
                                @else
                                    <span class="text-gray-500">{{ $item->icon ?? 'Sin imagen' }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="{{ $item->is_active ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $item->is_active ? 'Sí' : 'No' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.servicios.edit', $item) }}"
                                   class="text-blue-600 hover:text-blue-800 mr-3">
                                    ✏️
                                </a>
                                <button onclick="confirmDelete({{ $item->id }})"
                                        class="text-red-600 hover:text-red-800">
                                    🗑️
                                </button>
                                <form id="delete-form-{{ $item->id }}"
                                      action="{{ route('admin.servicios.destroy', $item) }}"
                                      method="POST"
                                      class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No hay servicios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</x-layouts.app>
