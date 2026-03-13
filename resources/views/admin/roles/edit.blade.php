@extends('adminlte::page')

@section('title', 'Editar Rol')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-edit mr-2"></i>
            Editar Rol: <small class="text-muted">{{ $role->name }}</small>
        </h1>
        <div>
            @can('roles.show')
                <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-info mr-1">
                    <i class="fas fa-eye mr-1"></i> Ver detalle
                </a>
            @endcan
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')
<form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Nombre del rol --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tag mr-1"></i> Datos del Rol</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group mb-0">
                        <label for="name">Nombre del Rol <span class="text-danger">*</span></label>

                        @if($protegido)
                            {{-- Rol protegido: mostrar como texto, enviar hidden --}}
                            <input type="hidden" name="name" value="{{ $role->name }}">
                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $role->name }}"
                                   readonly>
                            <small class="form-text text-warning">
                                <i class="fas fa-lock mr-1"></i>
                                Rol del sistema — el nombre no puede modificarse.
                            </small>
                        @else
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $role->name) }}"
                                   style="text-transform: uppercase;"
                                   maxlength="100">
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>
                </div>
                <div class="col-md-7">
                    @if($protegido)
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-shield-alt mr-1"></i>
                            <strong>Rol del sistema.</strong>
                            No puedes cambiar su nombre, pero sí puedes ajustar sus permisos.
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-1"></i>
                            Modifica el nombre y/o los permisos de este rol.
                            Los cambios afectan a todos los usuarios que tengan este rol asignado.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Matriz de permisos --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-key mr-1"></i> Permisos del Rol
                <span class="badge badge-secondary ml-1">
                    {{ count($permisosActivos) }} activos
                </span>
            </h3>
        </div>
        <div class="card-body">
            @include('admin.roles._matriz_permisos', [
                'permisosAgrupados' => $permisosAgrupados,
                'permisosActivos'   => old('permisos', $permisosActivos),
            ])
        </div>
        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mr-2">
                <i class="fas fa-times mr-1"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-save mr-1"></i> Actualizar Rol
            </button>
        </div>
    </div>

</form>

@include('admin.layouts.partials._alertas')
@stop
