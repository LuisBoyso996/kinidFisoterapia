<x-layouts.app>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Botón Crear nuevo horario -->
    <div class="mb-6 flex justify-end">
      <a href="{{ route('admin.horarios.create') }}"
         class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
        + Crear nuevo horario
      </a>
    </div>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Día</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Hora apertura - Hora cierre</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wide">Estado</th>
            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700 uppercase tracking-wide">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @if ($shude && $shude->count() > 0)
            @foreach ($shude as $item)
              <tr>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $item->day }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $item->hours }}</td>
                <td class="px-6 py-4 text-sm">
                  @if($item->is_active)
                    <span class="text-green-600 font-bold">Activo</span>
                  @else
                    <span class="text-red-600 font-bold">No activo</span>
                  @endif
                </td>
                <td class="px-6 py-4 text-center space-x-3">
                  <a href="{{ route('admin.horarios.edit', $item->id) }}" 
                     class="text-yellow-500 hover:text-yellow-700" title="Editar">
                    <!-- Icono lápiz Heroicons -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M11 4h2m-1-1v2m-6.414 2.586a2 2 0 010-2.828l4.828-4.828a2 2 0 012.828 0l4.828 4.828a2 2 0 010 2.828L7.828 20.828a2 2 0 01-1.414.586H4v-2.414a2 2 0 01.586-1.414L16.586 7.414z" />
                    </svg>
                  </a>

                  <form action="{{ route('admin.horarios.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirmDelete(event)">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="text-red-600 hover:text-red-800" title="Eliminar">
                      <!-- Icono basura Heroicons -->
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                      </svg>
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                No hay horarios registrados.
              </td>
            </tr>
          @endif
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
    function confirmDelete(event) {
      event.preventDefault();
      Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esta acción!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          event.target.submit();
        }
      });
      return false;
    }
  </script>
</x-layouts.app>
