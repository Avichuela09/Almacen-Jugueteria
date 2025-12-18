@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                {{-- Encabezado de la Tarjeta --}}
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"> Papelera de Reciclaje</h4>
                    <a href="{{ route('articulos.index') }}" class="btn btn-light btn-sm">
                        ⬅️ Volver al Inventario
                    </a>
                </div>

                <div class="card-body">
                    {{-- Mensaje si está vacía --}}
                    @if($articulosBorrados->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <h1 style="font-size: 3rem;"></h1>
                            <p class="fs-5">La papelera está limpia. No hay artículos eliminados.</p>
                        </div>
                    @else
                        {{-- Tabla con diseño --}}
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Descripción</th>
                                        <th scope="col">Eliminado el</th>
                                        <th scope="col" class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($articulosBorrados as $articulo)
                                    <tr>
                                        <td>#{{ $articulo->id }}</td>
                                        <td class="fw-bold">{{ $articulo->nombre }}</td>
                                        <td>{{ Str::limit($articulo->descripcion, 50) }}</td> {{-- Corta el texto si es muy largo --}}
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $articulo->deleted_at->format('d/m/Y H:i') }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('articulos.restaurar', $articulo->id) }}" 
                                               class="btn btn-success btn-sm"
                                               title="Recuperar este artículo">
                                                Restaurar
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection