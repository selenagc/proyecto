@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detalle de Etiqueta</h2>
    <p><strong>ID:</strong> {{ $etiqueta->id }}</p>
    <p><strong>Nombre:</strong> {{ $etiqueta->nombre }}</p>

    <a href="{{ route('etiquetas.index') }}" class="btn btn-secondary">Volver</a>
    <a href="{{ route('etiquetas.edit', $etiqueta->id) }}" class="btn btn-warning">Editar</a>
    <form action="{{ route('etiquetas.destroy', $etiqueta->id) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Eliminar</button>
    </form>
</div>
@endsection
