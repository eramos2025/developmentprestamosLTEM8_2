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
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Sede</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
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
                            <span class="text-muted">Todas las sedes</span>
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
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar al usuario {{ $usuario->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No hay usuarios registrados.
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
