@extends('adminlte::page')

@section('title', 'Detalle del Rol')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-shield-alt mr-2"></i>
            Rol: <small class="text-muted">{{ $role->name }}</small>
        </h1>
        <div>
            @can('roles.edit')
                <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit mr-1"></i> Editar Permisos
                </a>
            @endcan
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary ml-1">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')
<div class="row">

    {{-- ── Columna izquierda: resumen ─────────────────────────────────────── --}}
    <div class="col-md-4">

        {{-- Tarjeta de datos generales --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Información</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-borderless mb-0">
                    <tr class="border-bottom">
                        <th class="text-muted pl-3" width="45%">Nombre</th>
                        <td><strong class="text-primary">{{ $role->name }}</strong></td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Tipo</th>
                        <td>
                            @if($protegido)
                                <span class="badge badge-secondary">
                                    <i class="fas fa-lock mr-1"></i>Sistema
                                </span>
                            @else
                                <span class="badge badge-light border">
                                    <i class="fas fa-user-cog mr-1"></i>Personalizado
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Permisos</th>
                        <td>
                            <span class="badge badge-success px-2">
                                {{ $role->permissions->count() }}
                            </span>
                            <small class="text-muted">/ {{ $totalPermisosGlobal }}</small>
                        </td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Usuarios</th>
                        <td>
                            <span class="badge badge-info px-2">{{ $usuarios->count() }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted pl-3">Creado</th>
                        <td>{{ $role->created_at->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Barra de cobertura --}}
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie mr-1"></i> Cobertura de Permisos
                </h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-1">
                    <small class="text-muted">{{ $role->permissions->count() }} de {{ $totalPermisosGlobal }} permisos</small>
                    <strong class="{{ $cobertura >= 80 ? 'text-success' : ($cobertura >= 50 ? 'text-info' : 'text-warning') }}">
                        {{ $cobertura }}%
                    </strong>
                </div>
                <div class="progress" style="height:14px; border-radius:7px;">
                    <div class="progress-bar bg-{{ $cobertura >= 80 ? 'success' : ($cobertura >= 50 ? 'info' : ($cobertura >= 20 ? 'warning' : 'danger')) }}"
                         role="progressbar"
                         style="width:{{ $cobertura }}%">
                    </div>
                </div>

                @if($protegido)
                    <div class="alert alert-warning py-2 mt-3 mb-0 small">
                        <i class="fas fa-lock mr-1"></i>
                        Rol protegido. Solo se pueden editar sus permisos.
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ── Columna derecha: permisos y usuarios ───────────────────────────── --}}
    <div class="col-md-8">

        {{-- Permisos agrupados por módulo --}}
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-key mr-1"></i> Permisos Asignados
                    <span class="badge badge-secondary ml-1">{{ $role->permissions->count() }}</span>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @if($permisosAgrupados->isEmpty())
                    <p class="text-center text-muted py-4">
                        <i class="fas fa-ban fa-2x d-block mb-2"></i>
                        Este rol no tiene permisos asignados.
                    </p>
                @else
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="28%">Módulo</th>
                                <th>Acciones permitidas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permisosAgrupados as $modulo => $permisos)
                            <tr>
                                <td>
                                    <span class="font-weight-bold text-primary text-capitalize">
                                        <i class="fas fa-cube mr-1 small"></i>{{ $modulo }}
                                    </span>
                                </td>
                                <td>
                                    @foreach($permisos as $permiso)
                                        @php $accion = explode('.', $permiso->name, 2)[1] ?? $permiso->name; @endphp
                                        @php
                                            $color = match(true) {
                                                in_array($accion, ['index','show'])             => 'info',
                                                in_array($accion, ['create','store'])           => 'success',
                                                in_array($accion, ['edit','update'])            => 'warning',
                                                in_array($accion, ['destroy'])                  => 'danger',
                                                default                                         => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $color }} mr-1 mb-1">
                                            {{ $accion }}
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        {{-- Usuarios con este rol --}}
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users mr-1"></i> Usuarios con este Rol
                    <span class="badge badge-info ml-1">{{ $usuarios->count() }}</span>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @if($usuarios->isEmpty())
                    <p class="text-center text-muted py-4">
                        <i class="fas fa-user-slash fa-2x d-block mb-2"></i>
                        No hay usuarios con este rol.
                    </p>
                @else
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Sede</th>
                                <th>Estado</th>
                                <th class="text-center">Ver</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usuarios as $usuario)
                            <tr>
                                <td>
                                    <i class="fas fa-user-circle text-secondary mr-1"></i>
                                    {{ $usuario->name }}
                                </td>
                                <td><small>{{ $usuario->email }}</small></td>
                                <td>
                                    @if($usuario->sede)
                                        <small class="text-muted">
                                            <i class="fas fa-building mr-1"></i>
                                            {{ $usuario->sede->nombre }}
                                        </small>
                                    @else
                                        <small class="text-muted">Todas</small>
                                    @endif
                                </td>
                                <td>
                                    @if($usuario->activo)
                                        <span class="badge badge-success">Activo</span>
                                    @else
                                        <span class="badge badge-danger">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @can('usuarios.show')
                                        <a href="{{ route('admin.usuarios.show', $usuario->id) }}"
                                           class="btn btn-xs btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

    </div>
</div>

@include('admin.layouts.partials._alertas')
@stop
