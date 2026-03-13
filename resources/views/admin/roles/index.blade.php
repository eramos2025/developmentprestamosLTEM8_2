@extends('adminlte::page')

@section('title', 'Roles del Sistema')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-shield-alt mr-2"></i>Roles del Sistema</h1>
        @can('roles.create')
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Nuevo Rol
            </a>
        @endcan
    </div>
@stop

@section('content')

{{-- Resumen ─────────────────────────────────────────────────────────────────--}}
<div class="row mb-3">
    <div class="col-md-4">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-primary"><i class="fas fa-shield-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Roles Registrados</span>
                <span class="info-box-number">{{ $roles->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-success"><i class="fas fa-key"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Permisos en el Sistema</span>
                <span class="info-box-number">{{ $totalPermisos }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Usuarios Totales</span>
                <span class="info-box-number">{{ $totalUsuarios }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Tabla ────────────────────────────────────────────────────────────────────--}}
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list mr-1"></i> Listado de Roles</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="thead-dark">
                <tr>
                    <th width="5%">#</th>
                    <th width="20%">Nombre del Rol</th>
                    <th width="12%" class="text-center">Tipo</th>
                    <th width="30%">Cobertura de Permisos</th>
                    <th width="10%" class="text-center">Permisos</th>
                    <th width="10%" class="text-center">Usuarios</th>
                    <th width="13%" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                @php
                    $cobertura = $totalPermisos > 0
                        ? round(($role->permissions_count / $totalPermisos) * 100)
                        : 0;
                    $colorBarra = $cobertura >= 80 ? 'success'
                        : ($cobertura >= 50 ? 'info'
                        : ($cobertura >= 20 ? 'warning' : 'danger'));
                @endphp
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>

                    <td>
                        <strong class="text-primary">{{ $role->name }}</strong>
                        @if($role->protegido)
                            <i class="fas fa-lock text-muted ml-1 small"
                               title="Rol protegido — no se puede eliminar"
                               data-toggle="tooltip"></i>
                        @endif
                    </td>

                    <td class="text-center">
                        @if($role->protegido)
                            <span class="badge badge-secondary">
                                <i class="fas fa-cog mr-1"></i>Sistema
                            </span>
                        @else
                            <span class="badge badge-light border">
                                <i class="fas fa-user-cog mr-1"></i>Personalizado
                            </span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex align-items-center">
                            <div class="progress flex-grow-1 mr-2" style="height:10px; border-radius:5px;">
                                <div class="progress-bar bg-{{ $colorBarra }}"
                                     role="progressbar"
                                     style="width:{{ $cobertura }}%">
                                </div>
                            </div>
                            <small class="text-muted" style="min-width:36px;">
                                {{ $cobertura }}%
                            </small>
                        </div>
                    </td>

                    <td class="text-center">
                        <span class="badge badge-success px-2">{{ $role->permissions_count }}</span>
                    </td>

                    <td class="text-center">
                        <span class="badge badge-info px-2">{{ $role->users_count }}</span>
                    </td>

                    <td class="text-center">
                        @can('roles.show')
                            <a href="{{ route('admin.roles.show', $role->id) }}"
                               class="btn btn-sm btn-info" title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </a>
                        @endcan
                        @can('roles.edit')
                            <a href="{{ route('admin.roles.edit', $role->id) }}"
                               class="btn btn-sm btn-warning" title="Editar permisos">
                                <i class="fas fa-edit"></i>
                            </a>
                        @endcan
                        @can('roles.destroy')
                            @if(!$role->protegido && $role->users_count == 0)
                                <form action="{{ route('admin.roles.destroy', $role->id) }}"
                                      method="POST" class="d-inline form-eliminar">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            title="Eliminar"
                                            data-nombre="{{ $role->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-danger" disabled
                                    title="{{ $role->protegido ? 'Rol protegido del sistema' : 'Tiene usuarios asignados' }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            @endif
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="fas fa-shield-alt fa-2x mb-2 d-block"></i>
                        No hay roles registrados.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('admin.layouts.partials._alertas')
@stop

@section('js')
<script>
$(document).ready(function () {
    $('[data-toggle="tooltip"]').tooltip();

    $('.form-eliminar').on('submit', function (e) {
        e.preventDefault();
        const form   = this;
        const nombre = $(this).find('button[data-nombre]').data('nombre');
        Swal.fire({
            title: '¿Eliminar rol?',
            html:  `El rol <strong>${nombre}</strong> será eliminado permanentemente.`,
            icon:  'warning',
            showCancelButton:    true,
            confirmButtonColor:  '#e3342f',
            cancelButtonColor:   '#6c757d',
            confirmButtonText:   'Sí, eliminar',
            cancelButtonText:    'Cancelar',
        }).then(result => { if (result.isConfirmed) form.submit(); });
    });
});
</script>
@stop
