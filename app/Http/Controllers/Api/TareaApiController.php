<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaApiController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with(['categoria', 'etiquetas'])->latest()->get();
        return response()->json(['mensaje'=>'Lista de tareas','data'=>$tareas], 200);
    }

    public function show($id)
    {
        $tarea = Tarea::with(['categoria', 'etiquetas'])->findOrFail($id);
        return response()->json(['mensaje'=>'Detalle de tarea','data'=>$tarea], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'=>'required|string|max:255',
            'descripcion'=>'nullable|string',
            'categoria_id'=>'required|exists:categorias,id',
        ]);
        $data['estado'] = $request->has('estado') ? 'realizada' : 'pendiente';
        $tarea = Tarea::create($data);
        if ($request->has('etiquetas')) $tarea->etiquetas()->sync($request->etiquetas);
        return response()->json(['mensaje'=>'Tarea creada','data'=>$tarea], 201);
    }

    public function update(Request $request,$id)
    {
        $tarea = Tarea::findOrFail($id);
        $data = $request->validate([
            'titulo'=>'required|string|max:255',
            'descripcion'=>'nullable|string',
            'categoria_id'=>'required|exists:categorias,id',
        ]);
        $data['estado']=$request->has('estado')?'realizada':'pendiente';
        $tarea->update($data);
        if($request->has('etiquetas')) $tarea->etiquetas()->sync($request->etiquetas);
        else $tarea->etiquetas()->detach();
        return response()->json(['mensaje'=>'Tarea actualizada','data'=>$tarea],200);
    }

    public function destroy($id)
    {
        $tarea=Tarea::findOrFail($id);
        $tarea->delete();
        return response()->json(['mensaje'=>'Tarea eliminada'],200);
    }
}
