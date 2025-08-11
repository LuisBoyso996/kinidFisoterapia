{{-- resources/views/about-us/index.blade.php --}}
<x-layouts.app>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex justify-center mb-6">
    <h1 class="text-2xl font-bold text-white-800">Información de seccion nosotros</h1>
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

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Título</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Imagen</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Activo</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($aboutUs as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->title }}</td>
                           <td class="px-6 py-4 text-sm text-gray-900">
    @if($item->url_image || $item->image_url)
        <img src="{{ $item->url_image ?: $item->image_url }}" class="h-12 w-auto rounded" alt="Imagen">
    @else
        <span class="text-gray-500">Sin imagen</span>
    @endif
</td>

                            <td class="px-6 py-4 text-sm">
                                @if($item->is_active)
                                    <span class="text-green-600 font-bold">Sí</span>
                                @else
                                    <span class="text-red-600 font-bold">No</span>
                                @endif
                            </td>
                           <td class="px-6 py-4 text-center space-x-3">
    <a href="{{ route('admin.nosotros.edit', $item->id) }}"
       class="text-yellow-500 hover:text-yellow-700" title="Editar">
        <!-- Icono lápiz de Heroicons -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M11 4h2m-1-1v2m-6.414 2.586a2 2 0 010-2.828l4.828-4.828a2 2 0 012.828 0l4.828 4.828a2 2 0 010 2.828L7.828 20.828a2 2 0 01-1.414.586H4v-2.414a2 2 0 01.586-1.414L16.586 7.414z" />
        </svg>
    </a>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                No hay registros.
                            </td>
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
