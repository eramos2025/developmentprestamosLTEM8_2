@extends('adminlte::page')

@section('title', 'Nuevo Usuario')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-user-plus mr-2"></i>Nuevo Usuario</h1>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.usuarios.store') }}" method="POST">
            @csrf

            <div class="row">
                {{-- Nombre --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Nombre completo <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Nombre del usuario">
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Correo electrónico <span class="text-danger">*</span></label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="usuario@empresa.com">
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Password --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Contraseña <span class="text-danger">*</span></label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Mínimo 8 caracteres">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Confirmar password --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password_confirmation">Confirmar contraseña <span class="text-danger">*</span></label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               placeholder="Repetir contraseña">
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Rol --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="rod">Rol <span class="text-danger">*</span></label>
                        <select name="rod"
                                id="rod"
                                class="form-control select2 @error('rod') is-invalid @enderror">
                            <option value="">-- Seleccione un Rol --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ old('rod') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('rod')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Sede --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="sede_id">
                            Sede
                            <small class="text-muted">(requerida para Asistente y Agente)</small>
                        </label>
                        <select name="sede_id"
                                id="sede_id"
                                class="form-control select2 @error('sede_id') is-invalid @enderror">
                            <option value="">-- Sin sede (Admin / Supervisor / Analista) --</option>
                            @foreach($sedes as $sede)
                                <option value="{{ $sede->id }}"
                                    {{ old('sede_id') == $sede->id ? 'selected' : '' }}>
                                    [{{ $sede->codigo }}] {{ $sede->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('sede_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i>
                            Los roles Admin, Supervisor y Analista ven todas las sedes.
                            Asistente y Agente solo ven su sede asignada.
                        </small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times mr-1"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Guardar Usuario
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

        // Mostrar advertencia si Asistente/Agente no tiene sede
        $('#rod').on('change', function() {
            const rolesConSede = ['ASISTENTE', 'AGENTE'];
            const rolSeleccionado = $(this).val();
            const sedeSeleccionada = $('#sede_id').val();

            if (rolesConSede.includes(rolSeleccionado) && !sedeSeleccionada) {
                $('#sede_id').addClass('border-warning');
                $('#aviso-sede').remove();
                $('#sede_id').closest('.form-group').append(
                    '<div id="aviso-sede" class="text-warning mt-1">' +
                    '<i class="fas fa-exclamation-triangle"></i> ' +
                    'Este rol requiere una sede asignada.</div>'
                );
            } else {
                $('#sede_id').removeClass('border-warning');
                $('#aviso-sede').remove();
            }
        });
    });
</script>
@stop
