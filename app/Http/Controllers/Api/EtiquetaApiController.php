<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etiqueta;
use Illuminate\Http\Request;

class EtiquetaApiController extends Controller
{
    public function index()
    {
        $etiquetas = Etiqueta::latest()->get();
        return response()->json(['mensaje'=>'Lista de etiquetas','data'=>$etiquetas],200);
    }

    public function show($id)
    {
        $etiqueta = Etiqueta::findOrFail($id);
        return response()->json(['mensaje'=>'Detalle de etiqueta','data'=>$etiqueta],200);
    }

    public function store(Request $request)
    {
        $data=$request->validate(['nombre'=>'required|string|max:255']);
        $etiqueta=Etiqueta::create($data);
        return response()->json(['mensaje'=>'Etiqueta creada','data'=>$etiqueta],201);
    }

    public function update(Request $request,$id)
    {
        $etiqueta=Etiqueta::findOrFail($id);
        $data=$request->validate(['nombre'=>'required|string|max:255']);
        $etiqueta->update($data);
        return response()->json(['mensaje'=>'Etiqueta actualizada','data'=>$etiqueta],200);
    }

    public function destroy($id)
    {
        $etiqueta=Etiqueta::findOrFail($id);
        $etiqueta->delete();
        return response()->json(['mensaje'=>'Etiqueta eliminada'],200);
    }
}
