<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Categoria;
use App\Models\Etiqueta;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with(['categoria', 'etiquetas'])->get();
        $categorias = Categoria::all();
        $etiquetas = Etiqueta::all();
        return view('tareas.index', compact('tareas', 'categorias', 'etiquetas'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $etiquetas = Etiqueta::all();
        return view('tareas.create', compact('categorias', 'etiquetas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $data['estado'] = $request->has('estado') ? 'realizada' : 'pendiente';

        $tarea = Tarea::create($data);

        // Guardar etiquetas (si seleccionó alguna)
        if ($request->has('etiquetas')) {
            $tarea->etiquetas()->sync($request->etiquetas);
        }

        return redirect()->route('tareas.index')->with('success', 'Tarea creada con éxito');
    }

    public function edit(Tarea $tarea)
    {
        $categorias = Categoria::all();
        $etiquetas = Etiqueta::all();
        return view('tareas.edit', compact('tarea', 'categorias', 'etiquetas'));
    }

    public function update(Request $request, Tarea $tarea)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $data['estado'] = $request->has('estado') ? 'realizada' : 'pendiente';

        $tarea->update($data);

        // Actualizar etiquetas
        if ($request->has('etiquetas')) {
            $tarea->etiquetas()->sync($request->etiquetas);
        } else {
            $tarea->etiquetas()->detach();
        }

        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada con éxito');
    }

    public function destroy(Tarea $tarea)
    {
        $tarea->delete();
        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada');
    }
}
