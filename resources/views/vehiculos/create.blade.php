@extends('layouts.app')

@section('title', 'Registrar Vehículo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Registrar Nuevo Vehículo
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('vehiculos.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="placa" class="form-label fw-bold">Placa</label>
                            <input type="text" class="form-control @error('placa') is-invalid @enderror"
                                   id="placa" name="placa" value="{{ old('placa') }}"
                                   placeholder="Ej: ABC-1234">
                            @error('placa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="marca" class="form-label fw-bold">Marca</label>
                            <input type="text" class="form-control @error('marca') is-invalid @enderror"
                                   id="marca" name="marca" value="{{ old('marca') }}"
                                   placeholder="Ej: Toyota">
                            @error('marca')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="modelo" class="form-label fw-bold">Modelo</label>
                            <input type="text" class="form-control @error('modelo') is-invalid @enderror"
                                   id="modelo" name="modelo" value="{{ old('modelo') }}"
                                   placeholder="Ej: Corolla">
                            @error('modelo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="anio" class="form-label fw-bold">Año</label>
                            <input type="number" class="form-control @error('anio') is-invalid @enderror"
                                   id="anio" name="anio" value="{{ old('anio') }}"
                                   placeholder="Ej: 2024" min="1900" max="{{ date('Y') + 1 }}">
                            @error('anio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label fw-bold">Color</label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror"
                                   id="color" name="color" value="{{ old('color') }}"
                                   placeholder="Ej: Rojo">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="propietario" class="form-label fw-bold">Propietario</label>
                            <input type="text" class="form-control @error('propietario') is-invalid @enderror"
                                   id="propietario" name="propietario" value="{{ old('propietario') }}"
                                   placeholder="Ej: Juan Pérez">
                            @error('propietario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Guardar Vehículo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
