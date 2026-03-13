{{--
    ═══════════════════════════════════════════════════════════════════
    PARTIAL: _selector_sede.blade.php
    ═══════════════════════════════════════════════════════════════════
    Partial reutilizable para mostrar el selector de sede en formularios.

    ADMIN / SUPERVISOR / ANALISTA → ven el select con todas las sedes.
    ASISTENTE / AGENTE            → ven su sede como campo de solo lectura
                                    y un hidden con el valor automático.

    Uso:
        @include('admin.layouts.partials._selector_sede', [
            'sedes'         => $sedes,          // Collection de sedes
            'selected_sede' => $cliente->sede_id ?? null,  // Valor actual
        ])
    ═══════════════════════════════════════════════════════════════════
--}}

@if(auth()->user()->verTodasLasSedes())
    {{-- Admin / Supervisor / Analista: pueden elegir la sede --}}
    <div class="form-group">
        <label for="sede_id">
            Sede <span class="text-danger">*</span>
        </label>
        <select name="sede_id"
                id="sede_id"
                class="form-control select2 @error('sede_id') is-invalid @enderror">
            <option value="">-- Seleccione Sede --</option>
            @foreach($sedes as $sede)
                <option value="{{ $sede->id }}"
                    {{ (old('sede_id', $selected_sede ?? '') == $sede->id) ? 'selected' : '' }}>
                    [{{ $sede->codigo }}] {{ $sede->nombre }}
                </option>
            @endforeach
        </select>
        @error('sede_id')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

@else
    {{-- Asistente / Agente: sede asignada automáticamente --}}
    <input type="hidden"
           name="sede_id"
           value="{{ auth()->user()->sede_id }}">

    <div class="form-group">
        <label>Sede</label>
        <input type="text"
               class="form-control"
               value="{{ auth()->user()->sede->nombre ?? 'Sin sede asignada' }}"
               readonly
               disabled>
        <small class="form-text text-muted">
            <i class="fas fa-info-circle"></i>
            El registro se asignará automáticamente a tu sede.
        </small>
    </div>
@endif
