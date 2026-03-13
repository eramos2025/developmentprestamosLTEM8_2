@extends('adminlte::page')

@section('title', 'Sedes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-building mr-2"></i>Sedes</h1>
        @can('sedes.create')
            <a href="{{ route('admin.sedes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Nueva Sede
            </a>
        @endcan
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Usuarios</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sedes as $sede)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><code>{{ $sede->codigo }}</code></td>
                    <td>{{ $sede->nombre }}</td>
                    <td>{{ $sede->telefono ?? '—' }}</td>
                    <td>{{ $sede->responsable ?? '—' }}</td>
                    <td>
                        @if($sede->activo)
                            <span class="badge badge-success">Activa</span>
                        @else
                            <span class="badge badge-secondary">Inactiva</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-info">
                            {{ $sede->usuarios_count ?? $sede->usuarios()->count() }}
                        </span>
                    </td>
                    <td class="text-center">
                        @can('sedes.show')
                            <a href="{{ route('admin.sedes.show', $sede->id) }}"
                               class="btn btn-sm btn-info" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                        @endcan

                        @can('sedes.edit')
                            <a href="{{ route('admin.sedes.edit', $sede->id) }}"
                               class="btn btn-sm btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                        @endcan

                        @can('sedes.destroy')
                            <form action="{{ route('admin.sedes.destroy', $sede->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar la sede {{ $sede->nombre }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-building fa-2x mb-2 d-block"></i>
                        No hay sedes registradas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sedes->hasPages())
    <div class="card-footer">
        {{ $sedes->links() }}
    </div>
    @endif
</div>

@include('admin.layouts.partials._alertas')
@stop
