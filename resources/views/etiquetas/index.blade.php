@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Etiquetas</h2>
    <a href="{{ route('etiquetas.create') }}" class="btn btn-success mb-3">+ Nueva Etiqueta</a>

    <ul>
        @foreach($etiquetas as $etiqueta)
            <li>
                {{ $etiqueta->nombre }}
                <a href="{{ route('etiquetas.show', $etiqueta->id) }}">Ver</a> |
                <a href="{{ route('etiquetas.edit', $etiqueta->id) }}">Editar</a> |
                <form action="{{ route('etiquetas.destroy', $etiqueta->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
@endsection
