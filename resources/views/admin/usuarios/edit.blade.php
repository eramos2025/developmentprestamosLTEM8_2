@extends('adminlte::page')

@section('title', 'Editar Usuario')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-edit mr-2"></i>Editar Usuario: <small class="text-muted">{{ $usuario->name }}</small></h1>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nombre completo <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $usuario->name) }}">
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Correo electrónico <span class="text-danger">*</span></label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $usuario->email) }}">
                        @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">
                            Nueva contraseña
                            <small class="text-muted">(dejar vacío para mantener la actual)</small>
                        </label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Mínimo 8 caracteres">
                        @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password_confirmation">Confirmar contraseña</label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               placeholder="Repetir nueva contraseña">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="rod">Rol <span class="text-danger">*</span></label>
                        <select name="rod"
                                id="rod"
                                class="form-control select2 @error('rod') is-invalid @enderror">
                            <option value="">-- Seleccione un Rol --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ (old('rod', $usuario->roles->first()?->name) == $role->name) ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('rod') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="sede_id">Sede</label>
                        <select name="sede_id"
                                id="sede_id"
                                class="form-control select2 @error('sede_id') is-invalid @enderror">
                            <option value="">-- Sin sede (Admin / Supervisor / Analista) --</option>
                            @foreach($sedes as $sede)
                                <option value="{{ $sede->id }}"
                                    {{ (old('sede_id', $usuario->sede_id) == $sede->id) ? 'selected' : '' }}>
                                    [{{ $sede->codigo }}] {{ $sede->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('sede_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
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
                           {{ old('activo', $usuario->activo) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="activo">Usuario activo</label>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times mr-1"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Actualizar Usuario
                </button>
            </div>
        </form>
    </div>
</div>
@stop


@section('css')
<style>
    /* Restaura el borde Bootstrap que Select2 elimina */
    .select2-container--default .select2-selection--single {
        height: calc(2.25rem + 2px);
        padding: 0.375rem 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        line-height: 1.5;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 1.5;
        padding-left: 0;
        color: #495057;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.25rem + 2px);
    }
    /* Estado de error (is-invalid) */
    .is-invalid + .select2-container--default .select2-selection--single {
        border-color: #dc3545;
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('.select2').select2({        
        width: '100%',
        language: 'es',
         });
    });
</script>
@stop
