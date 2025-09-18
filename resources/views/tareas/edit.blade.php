@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Tarea</h2>

    <form action="{{ route('tareas.update', $tarea->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control" value="{{ $tarea->titulo }}" required>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control">{{ $tarea->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label>Categoría</label>
            <select name="categoria_id" class="form-control" required>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ $tarea->categoria_id == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Etiquetas</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach($etiquetas as $etiqueta)
                    <div class="form-check">
                        <input
                            type="checkbox"
                            name="etiquetas[]"
                            value="{{ $etiqueta->id }}"
                            class="form-check-input"
                            id="etiqueta{{ $etiqueta->id }}"
                            {{ $tarea->etiquetas->contains($etiqueta->id) ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="etiqueta{{ $etiqueta->id }}">{{ $etiqueta->nombre }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-check mb-3">
            <input
                type="checkbox"
                name="estado"
                value="realizada"
                class="form-check-input"
                id="estado"
                {{ $tarea->estado === 'realizada' ? 'checked' : '' }}
            >
            <label class="form-check-label" for="estado">¿Tarea realizada?</label>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar</button>
        <a href="{{ route('tareas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
