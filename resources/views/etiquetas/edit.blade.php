@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Etiqueta</h2>
    <form action="{{ route('etiquetas.update', $etiqueta->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="nombre">Nombre de la Etiqueta</label>
            <input type="text" name="nombre" id="nombre" value="{{ $etiqueta->nombre }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('etiquetas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
