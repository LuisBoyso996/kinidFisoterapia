<x-layouts.app>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Lista de contactos</h1>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nombre</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Correo</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Teléfono</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Servicio</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Mensaje</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Fecha</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $contact->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $contact->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $contact->phone }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $contact->service }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-pre-line">{{ $contact->message }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    onclick="confirmDelete({{ $contact->id }})"
                                    class="text-red-600 hover:text-red-800 transition duration-150 ease-in-out"
                                    title="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3m5 0H6"/>
                                    </svg>
                                </button>

                                <form id="delete-form-{{ $contact->id }}" action="{{ route('admin.contacto.destroy', $contact) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No hay contactos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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
