@extends('adminlte::page')

@section('title', 'Editar Sede')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-building mr-2"></i>Editar Sede: <small class="text-muted">{{ $sede->nombre }}</small></h1>
        <a href="{{ route('admin.sedes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sedes.update', $sede->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="codigo">Código <span class="text-danger">*</span></label>
                        <input type="text"
                               name="codigo"
                               id="codigo"
                               class="form-control @error('codigo') is-invalid @enderror"
                               value="{{ old('codigo', $sede->codigo) }}"
                               style="text-transform: uppercase;"
                               maxlength="20">
                        @error('codigo')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="form-group">
                        <label for="nombre">Nombre <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nombre"
                               id="nombre"
                               class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre', $sede->nombre) }}"
                               maxlength="200">
                        @error('nombre')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="direccion">Dirección</label>
                <input type="text"
                       name="direccion"
                       id="direccion"
                       class="form-control"
                       value="{{ old('direccion', $sede->direccion) }}"
                       maxlength="300">
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text"
                               name="telefono"
                               id="telefono"
                               class="form-control"
                               value="{{ old('telefono', $sede->telefono) }}"
                               maxlength="30">
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="form-group">
                        <label for="responsable">Responsable</label>
                        <input type="text"
                               name="responsable"
                               id="responsable"
                               class="form-control"
                               value="{{ old('responsable', $sede->responsable) }}"
                               maxlength="200">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="custom-control custom-switch">
                    <input type="checkbox"
                           class="custom-control-input"
                           id="activo"
                           name="activo"
                           value="1"
                           {{ old('activo', $sede->activo) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="activo">Sede activa</label>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('admin.sedes.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times mr-1"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Actualizar Sede
                </button>
            </div>
        </form>
    </div>
</div>
@stop
