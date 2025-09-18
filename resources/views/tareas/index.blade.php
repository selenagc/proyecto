@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tareas</h2>

    <!-- Botón de agregar nueva tarea -->
    <a href="{{ route('tareas.create') }}" class="btn btn-success mb-3">+ Nueva Tarea</a>

    <!-- Lista de todas las tareas -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre de la Tarea</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Etiquetas</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tareas as $tarea)
            <tr>
                <td>{{ $tarea->id }}</td>
                <td>{{ $tarea->titulo }}</td>
                <td>{{ $tarea->descripcion }}</td>
                <td>{{ $tarea->categoria->nombre ?? 'Sin categoría' }}</td>
                <td>
                    @foreach($tarea->etiquetas as $etiqueta)
                        <span class="badge bg-primary">{{ $etiqueta->nombre }}</span>
                    @endforeach
                </td>
                <td>
                    <form action="{{ route('tareas.update', $tarea->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="titulo" value="{{ $tarea->titulo }}">
                        <input type="hidden" name="descripcion" value="{{ $tarea->descripcion }}">
                        <input type="hidden" name="categoria_id" value="{{ $tarea->categoria_id }}">
                        @foreach($tarea->etiquetas as $etiqueta)
                            <input type="hidden" name="etiquetas[]" value="{{ $etiqueta->id }}">
                        @endforeach

                        <input type="checkbox" name="estado" value="realizada" onchange="this.form.submit()"
                            {{ $tarea->estado === 'realizada' ? 'checked' : '' }}>
                    </form>
                </td>

                <td class="d-flex gap-1">
                    <!-- Botón Ver -->
                    <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalVer{{ $tarea->id }}">Ver</button>

                    <!-- Botón Editar -->
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar{{ $tarea->id }}">Editar</button>

                    <!-- Form eliminar -->
                    <form action="{{ route('tareas.destroy', $tarea->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Ver -->
            <div class="modal fade" id="modalVer{{ $tarea->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title">Detalle de la Tarea</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Título:</strong> {{ $tarea->titulo }}</p>
                            <p><strong>Descripción:</strong> {{ $tarea->descripcion }}</p>
                            <p><strong>Categoría:</strong> {{ $tarea->categoria->nombre ?? 'Sin categoría' }}</p>
                            <p><strong>Etiquetas:</strong>
                                @foreach($tarea->etiquetas as $etiqueta)
                                    <span class="badge bg-primary">{{ $etiqueta->nombre }}</span>
                                @endforeach
                            </p>
                            <p><strong>Estado:</strong>
                                <span class="badge {{ $tarea->estado == 'realizada' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($tarea->estado) }}
                                </span>
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Editar -->
            <div class="modal fade" id="modalEditar{{ $tarea->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">Editar Tarea</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('tareas.update', $tarea->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Título</label>
                                    <input type="text" name="titulo" value="{{ $tarea->titulo }}" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Descripción</label>
                                    <textarea name="descripcion" class="form-control">{{ $tarea->descripcion }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label>Categoría</label>
                                    <select name="categoria_id" class="form-control">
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
                                                <input type="checkbox" name="etiquetas[]" value="{{ $etiqueta->id }}" class="form-check-input"
                                                       id="etiqueta{{ $etiqueta->id }}_edit"
                                                       {{ $tarea->etiquetas->contains($etiqueta->id) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="etiqueta{{ $etiqueta->id }}_edit">{{ $etiqueta->nombre }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" name="estado" value="realizada" class="form-check-input"
                                           id="estado{{ $tarea->id }}"
                                           {{ $tarea->estado === 'realizada' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="estado{{ $tarea->id }}">¿Tarea realizada?</label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @endforeach
        </tbody>
    </table>
</div>
@endsection
