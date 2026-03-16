@extends('adminlte::page')

@section('title', 'Usuarios')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users mr-2"></i>Usuarios del Sistema</h1>
        @can('usuarios.create')
            <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus mr-1"></i> Nuevo Usuario
            </a>
        @endcan
    </div>
@stop

@section('content')

{{-- ── Filtros de búsqueda ──────────────────────────────────────────────────── --}}
<div class="card card-outline card-primary mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-search mr-1"></i> Filtros de Búsqueda
        </h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body pb-0">
        <form method="GET" action="{{ route('admin.usuarios.index') }}" id="form-filtros">
            <div class="row">

                {{-- Buscar por nombre / email --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="small text-muted mb-1">Nombre o Email</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text"
                                   name="buscar"
                                   class="form-control"
                                   placeholder="Buscar por nombre o email..."
                                   value="{{ request('buscar') }}">
                        </div>
                    </div>
                </div>

                {{-- Filtro por Rol --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="small text-muted mb-1">Rol</label>
                        <select name="rol" class="form-control form-control-sm">
                            <option value="">-- Todos los roles --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ request('rol') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Filtro por Sede --}}
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="small text-muted mb-1">Sede</label>
                        <select name="sede_id" class="form-control form-control-sm">
                            <option value="">-- Todas las sedes --</option>
                            <option value="null" {{ request('sede_id') == 'null' ? 'selected' : '' }}>
                                Sin sede asignada
                            </option>
                            @foreach($sedes as $sede)
                                <option value="{{ $sede->id }}"
                                    {{ request('sede_id') == $sede->id ? 'selected' : '' }}>
                                    [{{ $sede->codigo }}] {{ $sede->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Filtro por Estado --}}
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="small text-muted mb-1">Estado</label>
                        <select name="activo" class="form-control form-control-sm">
                            <option value="">-- Todos --</option>
                            <option value="1" {{ request('activo') === '1' ? 'selected' : '' }}>
                                Activos
                            </option>
                            <option value="0" {{ request('activo') === '0' ? 'selected' : '' }}>
                                Inactivos
                            </option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-12 d-flex justify-content-end mb-3">
                    {{-- Limpiar filtros --}}
                    @if(request()->hasAny(['buscar', 'rol', 'sede_id', 'activo']))
                        <a href="{{ route('admin.usuarios.index') }}"
                           class="btn btn-sm btn-outline-secondary mr-2">
                            <i class="fas fa-times mr-1"></i> Limpiar filtros
                        </a>
                    @endif
                    {{-- Buscar --}}
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-search mr-1"></i> Buscar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── Tabla de usuarios ───────────────────────────────────────────────────── --}}
<div class="card">

    {{-- Resumen de resultados --}}
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <span class="text-muted small">
            <i class="fas fa-list mr-1"></i>
            {{ $usuarios->total() }} usuario(s) encontrado(s)
            @if(request()->hasAny(['buscar', 'rol', 'sede_id', 'activo']))
                <span class="badge badge-info ml-1">Filtros activos</span>
            @endif
        </span>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap mb-0">
            <thead class="thead-dark">
                <tr>
                    <th width="5%">#</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th width="12%">Rol</th>
                    <th width="18%">Sede</th>
                    <th width="8%" class="text-center">Estado</th>
                    <th width="12%" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                <tr>
                    <td class="text-muted">{{ $usuarios->firstItem() + $loop->index }}</td>

                    <td>
                        <i class="fas fa-user-circle text-secondary mr-1"></i>
                        {{ $usuario->name }}
                    </td>

                    <td>
                        <small>{{ $usuario->email }}</small>
                    </td>

                    <td>
                        @foreach($usuario->roles as $role)
                            <span class="badge badge-primary">{{ $role->name }}</span>
                        @endforeach
                    </td>

                    <td>
                        @if($usuario->sede)
                            <span class="badge badge-secondary">
                                <i class="fas fa-building mr-1"></i>
                                {{ $usuario->sede->nombre }}
                            </span>
                        @else
                            <span class="text-muted small">
                                <i class="fas fa-globe mr-1"></i>Todas las sedes
                            </span>
                        @endif
                    </td>

                    <td class="text-center">
                        @if($usuario->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>

                    <td class="text-center">
                        @can('usuarios.show')
                            <a href="{{ route('admin.usuarios.show', $usuario->id) }}"
                               class="btn btn-sm btn-info" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                        @endcan

                        @can('usuarios.edit')
                            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}"
                               class="btn btn-sm btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                        @endcan

                        @can('usuarios.destroy')
                            @if(auth()->id() != $usuario->id)
                            <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                  method="POST" class="d-inline form-eliminar">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        title="Eliminar"
                                        data-nombre="{{ $usuario->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                        @if(request()->hasAny(['buscar', 'rol', 'sede_id', 'activo']))
                            No se encontraron usuarios con los filtros aplicados.
                            <br>
                            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-sm btn-outline-secondary mt-2">
                                <i class="fas fa-times mr-1"></i> Limpiar filtros
                            </a>
                        @else
                            No hay usuarios registrados.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($usuarios->hasPages())
    <div class="card-footer">
        {{ $usuarios->links() }}
    </div>
    @endif
</div>

@include('admin.layouts.partials._alertas')
@stop

@section('js')
<script>
$(document).ready(function () {
    // Confirmación SweetAlert al eliminar
    $('.form-eliminar').on('submit', function (e) {
        e.preventDefault();
        const form   = this;
        const nombre = $(this).find('button[data-nombre]').data('nombre');
        Swal.fire({
            title: '¿Eliminar usuario?',
            html:  `Se eliminará a <strong>${nombre}</strong> permanentemente.`,
            icon:  'warning',
            showCancelButton:   true,
            confirmButtonColor: '#e3342f',
            cancelButtonColor:  '#6c757d',
            confirmButtonText:  'Sí, eliminar',
            cancelButtonText:   'Cancelar',
        }).then(result => { if (result.isConfirmed) form.submit(); });
    });

    // Enviar el formulario al cambiar cualquier select
    $('#form-filtros select').on('change', function () {
        $('#form-filtros').submit();
    });
});
</script>
@stop
