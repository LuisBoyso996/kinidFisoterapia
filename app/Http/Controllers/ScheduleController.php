<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // Mostrar listado de horarios
    public function index()
    {
        $shude = Schedule::all();
        return view('admin.horarios.index', compact('shude'));
    }

    // Mostrar formulario para crear horario
    public function create()
    {
        return view('admin.horarios.create');
    }

    // Guardar nuevo horario
    public function store(Request $request)
{
    $validated = $request->validate([
        'day' => 'required|string|max:255',
        'hours' => 'required|string|max:255',
        'is_active' => 'required|in:0,1',  // Cambié a requerido y restringido a 0 o 1
    ]);

    $validated['is_active'] = $request->input('is_active') == '1';

    Schedule::create($validated);

    session()->flash('swal', [
        'title' => '¡Horario creado!',
        'text' => 'Creado correctamente.',
        'icon' => 'success',
        'timer' => 3000,
        'showConfirmButton' => false,
    ]);

    return redirect()->route('admin.horarios.index');
}

    // Mostrar formulario para editar horario
    public function edit(Schedule $horario)
    {
        return view('admin.horarios.edit', compact('horario'));
    }

    // Actualizar horario
   public function update(Request $request, Schedule $horario)
{
    $validated = $request->validate([
        'day' => 'required|string|max:255',
        'hours' => 'required|string|max:255',
        'is_active' => 'required|in:0,1',
    ]);

    $validated['is_active'] = $request->input('is_active') == '1';

    $horario->update($validated);

    session()->flash('swal', [
        'title' => '¡Horario actualizado!',
        'text' => 'Actualizado correctamente.',
        'icon' => 'success',
        'timer' => 3000,
        'showConfirmButton' => false,
    ]);

    return redirect()->route('admin.horarios.index');
}

    // Opcional: método para eliminar si quieres agregarlo después
    public function destroy(Schedule $horario)
    {
        $horario->delete();
          

        session()->flash('swal', [
    'title' => '¡Horario borrado!',
    'text' => ' correctamente.',
    'icon' => 'success',
    'timer' => 3000,
    'showConfirmButton' => false,
]);

        return redirect()->route('admin.horarios.index');
    }
}
