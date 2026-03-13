@extends('adminlte::page')

@section('title', 'Nuevo Rol')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-plus-circle mr-2"></i>Nuevo Rol</h1>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
<form action="{{ route('admin.roles.store') }}" method="POST">
    @csrf

    {{-- Nombre del rol --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tag mr-1"></i> Datos del Rol</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="name">
                            Nombre del Rol <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Ej: COORDINADOR"
                               style="text-transform: uppercase;"
                               maxlength="100"
                               autofocus>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">
                            Se guardará en mayúsculas automáticamente.
                        </small>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Selecciona los permisos que tendrá este rol.
                        Puedes usar los botones <strong>Todos</strong> por módulo
                        o <strong>Seleccionar todo</strong> para asignar todos de una vez.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Matriz de permisos --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-key mr-1"></i> Asignación de Permisos
            </h3>
        </div>
        <div class="card-body">
            @include('admin.roles._matriz_permisos', [
                'permisosAgrupados' => $permisosAgrupados,
                'permisosActivos'   => old('permisos', []),
            ])
        </div>
        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mr-2">
                <i class="fas fa-times mr-1"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Guardar Rol
            </button>
        </div>
    </div>

</form>

@include('admin.layouts.partials._alertas')
@stop
