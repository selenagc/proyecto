<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaApiController extends Controller
{
    public function index()
    {
        $categorias = Categoria::latest()->get();
        return response()->json(['mensaje'=>'Lista de categorías','data'=>$categorias],200);
    }

    public function show($id)
    {
        $categoria = Categoria::findOrFail($id);
        return response()->json(['mensaje'=>'Detalle de categoría','data'=>$categoria],200);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nombre'=>'required|string|max:255']);
        $categoria=Categoria::create($data);
        return response()->json(['mensaje'=>'Categoría creada','data'=>$categoria],201);
    }

    public function update(Request $request,$id)
    {
        $categoria=Categoria::findOrFail($id);
        $data=$request->validate(['nombre'=>'required|string|max:255']);
        $categoria->update($data);
        return response()->json(['mensaje'=>'Categoría actualizada','data'=>$categoria],200);
    }

    public function destroy($id)
    {
        $categoria=Categoria::findOrFail($id);
        $categoria->delete();
        return response()->json(['mensaje'=>'Categoría eliminada'],200);
    }
}
