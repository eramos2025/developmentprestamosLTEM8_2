@extends('layouts.app')

@section('title', 'Detalle del Tipo de Préstamo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            {{-- Header Principal --}}
            <div class="card shadow mb-3">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice-dollar"></i> {{ $tipoPrestamo->nombre }}
                    </h4>
                </div>
            </div>

            <div class="row">
                {{-- Columna Izquierda: Información Básica --}}
                <div class="col-md-12 mb-3">
                    <div class="card shadow h-100">
                        <div class="card-header card-header-custom bg-primary text-white">
                            <i class="fas fa-info-circle"></i> Información Básica
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="20%">Nombre:</th>
                                    <td><strong>{{ $tipoPrestamo->nombre }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Descripción:</th>
                                    <td>{{ $tipoPrestamo->descripcion ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Método de Cálculo:</th>
                                    <td>
                                        <h6 class="text-primary">
                                                {{ $tipoPrestamo->metodo_calculo }}
                                        </h6>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sección de Frecuencias de Pago --}}
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header card-header-custom bg-warning text-dark">
                            <i class="fas fa-calendar-alt"></i> Frecuencias de Pago Habilitadas
                            <span class="badge bg-primary" id="countFrecuenciasHabilitadas">
                                {{ $tipoPrestamo->frecuenciasHabilitadas->count() }}
                            </span>
                        </div>
                        <div class="card-body">
                            @php
                                $frecuenciasHabilitadasIds = $tipoPrestamo->frecuenciasHabilitadas->pluck('id')->toArray();
                            @endphp

                            @if($todasFrecuencias->count() > 0)
                                <div id="frecuenciasList">
                                    @foreach($todasFrecuencias as $frecuencia)
                                        @php
                                            $habilitado = in_array($frecuencia->id, $frecuenciasHabilitadasIds);
                                        @endphp
                                        <div class="frecuencia-item d-flex align-items-center" data-frecuencia-id="{{ $frecuencia->id }}">
                                            <div class="form-check d-flex align-items-center">
                                                <input 
                                                    class="form-check-input frecuencia-checkbox me-2" 
                                                    type="checkbox" 
                                                    id="frec_{{ $frecuencia->id }}"
                                                    {{ $habilitado ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label frecuencia-label" for="frec_{{ $frecuencia->id }}">
                                                    <strong>{{ $frecuencia->nombre }}</strong>
                                                    <span class="text-muted small">
                                                        ({{ $frecuencia->factor_anual }} pagos/año)
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3">
                                    <button type="button" class="btn btn-success" id="btnModificarFrecuencias">
                                        <i class="fas fa-save"></i> Modificar
                                    </button>
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle"></i>
                                    No hay frecuencias de pago disponibles en el sistema.
                                    <a href="{{ url('/admin/frecuenciapago/'.$tipoPrestamo->id . '/edit') }}" class="alert-link">
                                        Crear frecuencia
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer con botones --}}
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                <a href="{{ url('/admin/tiposprestamos') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


{{--  SCRIPT DIRECTO - NO MOVER A @push renderiza mal JQUERY --}}
{{--  SCRIPT CON ESPERA DE JQUERY  --}}
<script>
console.log('🚀 SCRIPT DIRECTO CARGADO');

// Función para esperar jQuery
function esperarJQuery(callback) {
    if (typeof jQuery !== 'undefined') {
        console.log('✅ jQuery encontrado');
        callback(jQuery);
    } else {
        console.log('⏳ Esperando jQuery...');
        setTimeout(function() {
            esperarJQuery(callback);
        }, 50);
    }
}

// Esperar y ejecutar
esperarJQuery(function($) {
    console.log('✅ jQuery listo, iniciando script');
    
    $(document).ready(function() {
        console.log('✅ DOM READY');
        
        const tipoPrestamoId = {{ $tipoPrestamo->id }};
        let cambiosPendientes = false;

        console.log('🎯 Tipo Préstamo ID:', tipoPrestamoId);
        console.log('🔍 Botones encontrados:', $('#btnModificarFrecuencias').length);
        console.log('🔍 Checkboxes encontrados:', $('.frecuencia-checkbox').length);

        // Detectar cambios en checkboxes
        $('.frecuencia-checkbox').on('change', function() {
            console.log('☑️ Checkbox cambió');
            cambiosPendientes = true;
            
            const count = $('.frecuencia-checkbox:checked').length;
            $('#countFrecuenciasHabilitadas').text(count);
            
            $('#btnModificarFrecuencias')
                .removeClass('btn-success')
                .addClass('btn-warning')
                .html('<i class="fas fa-exclamation-triangle"></i> Hay cambios sin guardar');
        });

        // CLICK EN BOTÓN MODIFICAR
        $('#btnModificarFrecuencias').on('click', function(e) {
            e.preventDefault();
            console.log('🖱️ ¡¡¡CLICK EN BOTÓN MODIFICAR!!!');
            
            if (!cambiosPendientes) {
                alert('No hay cambios para guardar');
                console.log('⚪ No hay cambios');
                return;
            }

            console.log('✅ Procesando cambios...');
            
            const $btn = $(this);
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

            // Recopilar datos
            const frecuencias = {};
            let orden = 1;

            $('.frecuencia-checkbox').each(function() {
                const frecuenciaId = $(this).closest('.frecuencia-item').data('frecuencia-id');
                const habilitado = $(this).is(':checked');

                frecuencias[frecuenciaId] = {
                    habilitado: habilitado ? 1 : 0,
                    orden: habilitado ? orden++ : 999
                };
            });

            console.log('📦 Datos:', frecuencias);
            //console.log('🔗 URL:', '/api/admin/tiposprestamos/{{ $tipoPrestamo->id }}/frecuencias');
            console.log('🔗 URL:', '/admin/api/tiposprestamos/{{ $tipoPrestamo->id }}/frecuencias');
            //url: '/api/admin/tiposprestamos/{{ $tipoPrestamo->id }}/frecuencias',

            // AJAX
            $.ajax({
                url: '/admin/api/tiposprestamos/{{ $tipoPrestamo->id }}/frecuencias',
                method: 'PUT',
                data: {
                    frecuencias: frecuencias,
                    _token: '{{ csrf_token() }}',
                    _method: 'PUT'
                },
                beforeSend: function() {
                    console.log('📡 Enviando petición...');
                },
                success: function(response) {
                    console.log('✅ ÉXITO:', response);
                    
                    alert('¡Frecuencias actualizadas correctamente!');
                    
                    cambiosPendientes = false;
                    $btn.removeClass('btn-warning').addClass('btn-success').html('<i class="fas fa-save"></i> Modificar');
                    
                    if (response.habilitadas !== undefined) {
                        $('#countFrecuenciasHabilitadas').text(response.habilitadas);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('❌ ERROR:', xhr);
                    console.error('📛 Status:', status);
                    console.error('📛 Error:', error);
                    console.error('📄 Respuesta:', xhr.responseText);
                    
                    alert('Error al actualizar: ' + (xhr.responseJSON?.message || xhr.status));
                    
                    $btn.removeClass('btn-info').addClass('btn-warning').html('<i class="fas fa-exclamation-triangle"></i> Error');
                },
                complete: function() {
                    console.log('🏁 Petición completada');
                    $btn.prop('disabled', false);
                }
            });
        });

        // Click en labels
        $('.frecuencia-label').on('click', function(e) {
            if (e.target.tagName !== 'INPUT') {
                const $checkbox = $(this).closest('.form-check').find('.frecuencia-checkbox');
                $checkbox.prop('checked', !$checkbox.is(':checked')).trigger('change');
            }
        });

        // Advertencia al salir
        window.addEventListener('beforeunload', function(e) {
            if (cambiosPendientes) {
                e.preventDefault();
                e.returnValue = '¿Está seguro? Hay cambios sin guardar.';
            }
        });

        console.log('✅ Todo inicializado correctamente');
    });
});
</script>



@endsection

@push('styles')
<style>
.frecuencia-item {
    padding: 10px 15px;
    margin-bottom: 5px;
    background-color: #f8f9fa;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.frecuencia-item:hover {
    background-color: #e9ecef;
    transform: translateX(3px);
}

.frecuencia-checkbox {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.frecuencia-label {
    cursor: pointer;
    margin-bottom: 0;
    user-select: none;
}

.card-header-custom {
    padding: 0.75rem 1.25rem;
    font-weight: 600;
    font-size: 1rem;
}
</style>
@endpush

@push('scripts')

@endpush