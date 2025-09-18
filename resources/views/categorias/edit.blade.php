@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Categoría</h2>
    <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="nombre">Nombre de la Categoría</label>
            <input type="text" name="nombre" id="nombre" value="{{ $categoria->nombre }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
