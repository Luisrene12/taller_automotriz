@extends('layouts.app')

@section('title', 'Listado de Vehículos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">
        <i class="fas fa-car me-2 text-primary"></i>Listado de Vehículos
    </h1>
    <a href="{{ route('vehiculos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nuevo Vehículo
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Placa</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>Color</th>
                        <th>Propietario</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehiculos as $vehiculo)
                        <tr>
                            <td>{{ $vehiculo->id }}</td>
                            <td><span class="badge bg-secondary">{{ $vehiculo->placa }}</span></td>
                            <td>{{ $vehiculo->marca }}</td>
                            <td>{{ $vehiculo->modelo }}</td>
                            <td>{{ $vehiculo->anio }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $vehiculo->color }}</span>
                            </td>
                            <td>{{ $vehiculo->propietario }}</td>
                            <td class="text-center">
                                <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Está seguro de eliminar este vehículo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No hay vehículos registrados.
                                <br>
                                <a href="{{ route('vehiculos.create') }}" class="btn btn-primary btn-sm mt-2">
                                    Registrar primer vehículo
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
