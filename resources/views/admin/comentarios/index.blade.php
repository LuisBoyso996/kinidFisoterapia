{{-- resources/views/comments/index.blade.php --}}
<x-layouts.app>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white-800">Comentarios</h1>
            <a href="{{ route('admin.comentarios.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Registrar comentario de cliente
            </a>
        </div>

        @if(session('swal'))
            <script>
                Swal.fire(@json(session('swal')));
            </script>
        @endif

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nombre</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Comentario</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Activo</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($comments as $item)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $item->name ?? 'Anónimo' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($item->comment, 60) }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($item->is_active)
                                    <span class="text-green-600 font-bold">Sí</span>
                                @else
                                    <span class="text-red-600 font-bold">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center space-x-3">
                                <a href="{{ route('admin.comentarios.edit', $item) }}" class="text-yellow-500 hover:text-yellow-700">Editar</a>

                                <form action="{{ route('admin.comentarios.destroy', $item) }}" method="POST" class="inline-block form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-500 hover:text-red-700 btn-delete">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                No hay comentarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Script para confirmar eliminación con SweetAlert --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function () {
                    let form = this.closest('form');

                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: "¡No podrás revertir esto!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-layouts.app>
