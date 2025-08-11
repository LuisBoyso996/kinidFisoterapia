<x-layouts.app>
   <div class="overflow-x-auto bg-white rounded-xl shadow p-4">
    @if (!$setting || (!$setting->site_name && !$setting->domain && !$setting->email && !$setting->phone && !$setting->address && empty($setting->social_links) && !$setting->logo_path))
        <div class="text-center text-gray-500 py-10">
            <p class="text-lg">No has configurado los datos del sitio web.</p>
     <a href="{{ route('admin.configuracion.edit') }}" 
   class="mt-4 inline-block bg-indigo-600 dark:bg-indigo-500 hover:bg-indigo-700 dark:hover:bg-indigo-600 text-white dark:text-gray-100 px-4 py-2 rounded-lg shadow">
   Agregar datos
</a>
        </div>
    @else
        <table class="w-full text-sm text-left text-gray-700">
            <tbody>
                <tr><th class="font-semibold pr-4 py-2">Nombre del sitio</th><td>{{ $setting->site_name }}</td></tr>
                <tr><th class="font-semibold pr-4 py-2">Dominio</th><td>{{ $setting->domain }}</td></tr>
                <tr><th class="font-semibold pr-4 py-2">Correo electrónico</th><td>{{ $setting->email }}</td></tr>
                <tr><th class="font-semibold pr-4 py-2">Teléfono</th><td>{{ $setting->phone }}</td></tr>
                <tr><th class="font-semibold pr-4 py-2">Dirección</th><td>{{ $setting->address }}</td></tr>
                <tr>
                    <th class="font-semibold pr-4 py-2">Redes Sociales</th>
                    <td>
                        @foreach ($setting->social_links ?? [] as $platform => $url)
                            <div><strong>{{ ucfirst($platform) }}:</strong> <a href="{{ $url }}" class="text-blue-500 underline" target="_blank" rel="noopener noreferrer">{{ $url }}</a></div>
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <th class="font-semibold pr-4 py-2">Logo</th>
                    <td>
                        @if ($setting->logo_path)
                            <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="Logo" class="h-16">
                        @else
                            <span class="text-gray-500">No se ha subido ningún logo</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('admin.configuracion.edit') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow">Editar configuración</a>
        </div>
    @endif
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
</x-layouts.app>
