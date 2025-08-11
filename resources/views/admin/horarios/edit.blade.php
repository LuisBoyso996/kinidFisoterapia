<x-layouts.app>
  <div class="max-w-3xl mx-auto py-10">

    <h1 class="text-2xl font-bold mb-6">Editar Horario</h1>

    @if ($errors->any())
      <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.horarios.update', $horario) }}" method="POST" class="space-y-6">
      @csrf
      @method('PUT')

      <div>
        <label for="day" class="block font-semibold mb-1">Día</label>
        <input 
          type="text" 
          name="day" 
          id="day" 
          value="{{ old('day', $horario->day) }}"
          class="w-full rounded border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Ejemplo: Lunes"
          required
        >
      </div>

      <div>
        <label for="hours" class="block font-semibold mb-1">Hora apertura - Hora cierre</label>
        <input 
          type="text" 
          name="hours" 
          id="hours" 
          value="{{ old('hours', $horario->hours) }}"
          class="w-full rounded border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Ejemplo: 08:00 - 17:00"
          required
        >
      </div>

      <!-- Aquí va el grupo radio para estado -->
      <div>
        <label class="block font-semibold mb-1">Estado</label>
        <div class="flex items-center space-x-6">
          <label class="inline-flex items-center">
            <input 
              type="radio" 
              name="is_active" 
              value="1" 
              {{ old('is_active', $horario->is_active) == 1 ? 'checked' : '' }}
              class="form-radio text-blue-600"
            >
            <span class="ml-2">Activo</span>
          </label>
          <label class="inline-flex items-center">
            <input 
              type="radio" 
              name="is_active" 
              value="0" 
              {{ old('is_active', $horario->is_active) == 0 ? 'checked' : '' }}
              class="form-radio text-gray-600"
            >
            <span class="ml-2">No activo</span>
          </label>
        </div>
      </div>

      <div>
        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
          Actualizar
        </button>
        <a href="{{ route('admin.horarios.index') }}" class="ml-4 text-gray-600 hover:underline">Cancelar</a>
      </div>
    </form>

  </div>
</x-layouts.app>
