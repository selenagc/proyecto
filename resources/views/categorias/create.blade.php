@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Crear Categoría</h2>
        <form action="{{ route('categorias.store') }}" method="POST">
            @csrf
            <input type="text" name="nombre" required>
            <button type="submit">Guardar</button>
        </form>

</div>
@endsection
