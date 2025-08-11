<x-layouts.app>
    
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-white-800">Lista de Banners</h1>
        <a href="{{ route('admin.baner.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
            Crear Banner
        </a>
    </div>

    @if($banners->isEmpty())
        <div class="bg-white border border-gray-200 rounded-md shadow p-6 text-center text-gray-500">
            No hay banners registrados.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($banners as $banner)
                <div class="bg-white border border-gray-200 rounded-xl shadow overflow-hidden flex flex-col">
               
                    @if($banner->url_image || $banner->image_url)
    <img src="{{ $banner->url_image ?? $banner->image_url }}" alt="Imagen del Banner" class="w-full h-48 object-cover">
@endif

<div class="p-4 flex flex-col flex-1">
                        <h2 class="text-lg font-bold text-gray-800 mb-1">{{ $banner->title ?? '-' }}</h2>
                        <p class="text-gray-600 mb-2">{{ $banner->subtitle ?? '-' }}</p>

                        <div class="mt-auto flex justify-between items-center">
                            <span class="text-sm font-medium {{ $banner->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $banner->is_active ? 'Activo' : 'Inactivo' }}
                            </span>

                            <div class="space-x-2">
                                <a href="{{ route('admin.baner.edit', $banner) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                    Editar
                                </a>

                                <form action="{{ route('admin.baner.destroy', $banner) }}" method="POST" class="inline-block delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-600 hover:text-red-900 text-sm font-medium btn-delete">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $banners->links() }}
        </div>
    @endif

    {{-- SweetAlert al guardar --}}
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

    {{-- SweetAlert al eliminar --}}
    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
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
                        this.closest('form').submit();
                    }
                });
            });
        });
    </script>
</x-layouts.app>
