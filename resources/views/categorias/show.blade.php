@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detalle de Categoría</h2>
    <p><strong>ID:</strong> {{ $categoria->id }}</p>
    <p><strong>Nombre:</strong> {{ $categoria->nombre }}</p>

    <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver</a>
    <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-warning">Editar</a>
    <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Eliminar</button>
    </form>
</div>
@endsection
