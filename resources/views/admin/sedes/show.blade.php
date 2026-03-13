@extends('adminlte::page')

@section('title', 'Detalle de Sede')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-building mr-2"></i>
            Sede: <small class="text-muted">{{ $sede->nombre }}</small>
        </h1>
        <div>
            @can('sedes.edit')
                <a href="{{ route('admin.sedes.edit', $sede->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit mr-1"></i> Editar
                </a>
            @endcan
            <a href="{{ route('admin.sedes.index') }}" class="btn btn-secondary ml-1">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')

<div class="row">

    {{-- ── Datos de la Sede ───────────────────────────────────────────────── --}}
    <div class="col-md-5">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i> Información General
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-borderless mb-0">
                    <tr class="border-bottom">
                        <th class="text-muted pl-3" width="40%">Código</th>
                        <td><code class="text-primary font-weight-bold">{{ $sede->codigo }}</code></td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Nombre</th>
                        <td>{{ $sede->nombre }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Dirección</th>
                        <td>{{ $sede->direccion ?? '—' }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Teléfono</th>
                        <td>{{ $sede->telefono ?? '—' }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Responsable</th>
                        <td>{{ $sede->responsable ?? '—' }}</td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Estado</th>
                        <td>
                            @if($sede->activo)
                                <span class="badge badge-success px-3 py-1">
                                    <i class="fas fa-check-circle mr-1"></i> Activa
                                </span>
                            @else
                                <span class="badge badge-secondary px-3 py-1">
                                    <i class="fas fa-times-circle mr-1"></i> Inactiva
                                </span>
                            @endif
                        </td>
                    </tr>
                    <tr class="border-bottom">
                        <th class="text-muted pl-3">Creada</th>
                        <td>{{ $sede->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted pl-3">Actualizada</th>
                        <td>{{ $sede->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- ── Usuarios asignados a esta Sede ─────────────────────────────────── --}}
    <div class="col-md-7">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users mr-1"></i>
                    Usuarios asignados
                    <span class="badge badge-info ml-2">{{ $sede->usuarios->count() }}</span>
                </h3>
            </div>
            <div class="card-body p-0">
                @if($sede->usuarios->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-user-slash fa-3x mb-3 d-block"></i>
                        <p>No hay usuarios asignados a esta sede.</p>
                        @can('usuarios.create')
                            <a href="{{ route('admin.usuarios.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-user-plus mr-1"></i> Crear Usuario
                            </a>
                        @endcan
                    </div>
                @else
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sede->usuarios as $usuario)
                            <tr>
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
                                    @if($usuario->activo)
                                        <span class="badge badge-success">Activo</span>
                                    @else
                                        <span class="badge badge-danger">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @can('usuarios.show')
                                        <a href="{{ route('admin.usuarios.show', $usuario->id) }}"
                                           class="btn btn-sm btn-info" title="Ver usuario">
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
