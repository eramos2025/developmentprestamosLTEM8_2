@extends('adminlte::page')

@section('title', 'Detalle de Usuario')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-user mr-2"></i>
            Usuario: <small class="text-muted">{{ $usuario->name }}</small>
        </h1>
        <div>
            @can('usuarios.edit')
                <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit mr-1"></i> Editar
                </a>
            @endcan
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary ml-1">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')

<div class="row">

    {{-- ── Datos del Usuario ───────────────────────────────────────────────── --}}
    <div class="col-md-5">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-id-card mr-1"></i> Información General
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-borderless mb-0">
                    <tr class="border-bottom">
                        <th class="text-muted pl-3" width="38%">ID</th>
                        <td><code># {{ $usuario->id }}</code></td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Nombre</th>
                        <td>{{ $usuario->name }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Email</th>
                        <td>{{ $usuario->email }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Estado</th>
                        <td>
                            @if($usuario->activo)
                                <span class="badge badge-success px-3 py-1">
                                    <i class="fas fa-check-circle mr-1"></i> Activo
                                </span>
                            @else
                                <span class="badge badge-danger px-3 py-1">
                                    <i class="fas fa-times-circle mr-1"></i> Inactivo
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Sede</th>
                        <td>
                            @if($usuario->sede)
                                <span class="badge badge-secondary px-2 py-1">
                                    <i class="fas fa-building mr-1"></i>
                                    {{ $usuario->sede->nombre }}
                                </span>
                                <small class="text-muted d-block mt-1">
                                    <code>{{ $usuario->sede->codigo }}</code>
                                </small>
                            @else
                                <span class="text-muted">
                                    <i class="fas fa-globe mr-1"></i> Todas las sedes
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Creado</th>
                        <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted pl-3">Actualizado</th>
                        <td>{{ $usuario->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- ── Rol y Permisos ──────────────────────────────────────────────────── --}}
    <div class="col-md-7">

        {{-- Rol asignado --}}
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-shield-alt mr-1"></i> Rol Asignado
                </h3>
            </div>
            <div class="card-body">
                @forelse($usuario->roles as $role)
                    <span class="badge badge-primary px-3 py-2" style="font-size: 0.95rem;">
                        <i class="fas fa-user-tag mr-1"></i> {{ $role->name }}
                    </span>
                @empty
                    <span class="text-muted">
                        <i class="fas fa-exclamation-triangle text-warning mr-1"></i>
                        Sin rol asignado
                    </span>
                @endforelse

                {{-- Indicador de alcance de sede --}}
                <div class="mt-3">
                    @if($usuario->tieneRestriccionDeSede())
                        <div class="alert alert-warning py-2 mb-0">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            <strong>Alcance restringido:</strong>
                            Solo puede operar en
                            <strong>{{ $usuario->sede->nombre ?? 'sede no asignada' }}</strong>.
                        </div>
                    @else
                        <div class="alert alert-success py-2 mb-0">
                            <i class="fas fa-globe mr-1"></i>
                            <strong>Alcance global:</strong>
                            Puede ver registros de todas las sedes.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Permisos del usuario (heredados del rol) --}}
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-key mr-1"></i> Permisos del Rol
                    <span class="badge badge-secondary ml-2">
                        {{ $usuario->getAllPermissions()->count() }}
                    </span>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @php
                    // Agrupar permisos por módulo (antes del primer punto)
                    $permisosPorModulo = $usuario->getAllPermissions()
                        ->groupBy(fn($p) => explode('.', $p->name)[0])
                        ->sortKeys();
                @endphp

                @if($permisosPorModulo->isEmpty())
                    <p class="text-muted text-center py-3">Sin permisos asignados.</p>
                @else
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="35%">Módulo</th>
                                <th>Acciones permitidas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permisosPorModulo as $modulo => $permisos)
                            <tr>
                                <td>
                                    <span class="font-weight-bold text-primary text-capitalize">
                                        {{ $modulo }}
                                    </span>
                                </td>
                                <td>
                                    @foreach($permisos as $permiso)
                                        @php $accion = explode('.', $permiso->name, 2)[1] ?? $permiso->name; @endphp
                                        <span class="badge badge-light border mr-1 mb-1">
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

    </div>
</div>

@include('admin.layouts.partials._alertas')

@stop
