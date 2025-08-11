<x-layouts.app>
    <h1 class="text-2xl font-bold text-white-800 text-center">Lista de Articulos</h1>

    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 pt-2">
        <a href="{{ route('admin.posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Nuevo Post</a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Imagen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-6 py-4">
    @if ($post->image_path)
        <img src="{{ asset('storage/' . $post->image_path) }}" class="w-16 h-16 object-cover rounded border" alt="{{ $post->title }}">
    @elseif ($post->url_image)
        <img src="{{ $post->url_image }}" class="w-16 h-16 object-cover rounded border" alt="{{ $post->title }}">
    @else
        <span class="text-gray-400 text-sm">Sin imagen</span>
    @endif
</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $post->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $post->category->name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="{{ $post->is_active ? 'text-green-600' : 'text-red-600' }} font-semibold">
                                {{ $post->is_active ? 'Publicado' : 'Borrador' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm flex gap-2">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:underline">Editar</a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"  class="form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No hay posts registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('.form-delete');
        forms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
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
