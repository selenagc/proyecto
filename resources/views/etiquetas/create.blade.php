@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Etiqueta</h2>
    <form action="{{ route('etiquetas.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="nombre">Nombre de la Etiqueta</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>
        <button class="btn btn-success">Guardar</button>
        <a href="{{ route('etiquetas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
