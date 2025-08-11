<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
   /**
     * Lista todos los comentarios.
     */
    public function index()
    {
        $comments = Comment::latest()->paginate(10);
        return view('admin.comentarios.index', compact('comments'));
    }

    /**
     * Muestra el formulario de creación.
     */
    public function create()
    {
        return view('admin.comentarios.create');
    }

    /**
     * Guarda un nuevo comentario.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'nullable|string|max:255',
            'comment'  => 'required|string',
            'is_active'=> 'boolean'
        ]);

        Comment::create($request->only(['name', 'comment', 'is_active']));

        return redirect()->route('admin.comentarios.index')
            ->with('swal', [
                'icon'  => 'success',
                'title' => 'Comentario creado con éxito'
            ]);
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Comment $comentario)
    {
        return view('admin.comentarios.edit', compact('comentario'));
    }

    /**
     * Actualiza un comentario existente.
     */
    public function update(Request $request, Comment $comentario)
    {
        $request->validate([
            'name'     => 'nullable|string|max:255',
            'comment'  => 'required|string',
            'is_active'=> 'boolean'
        ]);

        $comentario->update($request->only(['name', 'comment', 'is_active']));

        return redirect()->route('admin.comentarios.index')
            ->with('swal', [
                'icon'  => 'success',
                'title' => 'Comentario actualizado con éxito'
            ]);
    }

    /**
     * Elimina un comentario.
     */
    public function destroy(Comment $comentario)
    {
        $comentario->delete();

        return redirect()->route('admin.comentarios.index')
            ->with('swal', [
                'icon'  => 'success',
                'title' => 'Comentario eliminado con éxito'
            ]);
    }
}
