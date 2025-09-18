@extends('layouts.app')

@section('content')
<h2>{{ $tarea->nombre }}</h2>
<p>{{ $tarea->descripcion }}</p>
<p>Categoría: {{ $tarea->categoria->nombre ?? 'Sin categoría' }}</p>
<p>Etiquetas:
    @foreach($tarea->etiquetas as $etiqueta)
        {{ $etiqueta->nombre }}
    @endforeach
</p>
<a href="{{ route('tareas.index') }}">Volver</a>
@endsection
