{{--
    ═══════════════════════════════════════════════════════════════════
    PARTIAL: _matriz_permisos.blade.php
    ═══════════════════════════════════════════════════════════════════
    Matriz de permisos agrupados por módulo con checkboxes.
    Incluye botones de "Seleccionar todo el módulo".

    Variables requeridas:
      $permisosAgrupados  — Collection agrupada por módulo
      $permisosActivos    — array de nombres de permisos activos (para editar)
                            pasar [] para crear
    ═══════════════════════════════════════════════════════════════════
--}}

{{-- Controles globales --}}
<div class="d-flex align-items-center mb-3">
    <button type="button" class="btn btn-sm btn-success mr-2" id="btn-seleccionar-todo">
        <i class="fas fa-check-double mr-1"></i> Seleccionar todo
    </button>
    <button type="button" class="btn btn-sm btn-outline-secondary mr-3" id="btn-deseleccionar-todo">
        <i class="fas fa-times mr-1"></i> Deseleccionar todo
    </button>
    <small class="text-muted">
        <span id="contador-permisos">0</span> permisos seleccionados
    </small>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-sm table-hover" id="tabla-permisos">
        <thead class="thead-dark">
            <tr>
                <th width="18%" class="align-middle">Módulo</th>
                <th width="7%" class="text-center align-middle">
                    <small>Listado</small><!-- <small>index</small> --> 
                </th>
                <th width="7%" class="text-center align-middle">
                    <small>Mostrar (Ver)</small><!-- <small>show</small> -->
                </th>
                <th width="7%" class="text-center align-middle">
                    <small>Crear</small><!-- <small>create</small> -->
                </th>
                <th width="7%" class="text-center align-middle">
                    <small>store (Guardar)</small>
                </th>
                <th width="7%" class="text-center align-middle">
                    <small>Editar</small>
                </th>
                <th width="7%" class="text-center align-middle">
                    <small>update (Actualizar)</small>
                </th>
                <th width="7%" class="text-center align-middle">
                    <small>Eliminar</small>
                </th>
                <th class="align-middle">Otros permisos</th>
                <th width="10%" class="text-center align-middle">
                    <small class="text-success">Todos</small>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($permisosAgrupados as $modulo => $permisos)
            @php
                // Separar permisos estándar de los especiales
                $estandar  = ['index','show','create','store','edit','update','destroy'];
                $especiales = $permisos->filter(fn($p) =>
                    ! in_array(explode('.', $p->name, 2)[1] ?? '', $estandar)
                );
            @endphp
            <tr>
                {{-- Nombre del módulo --}}
                <td class="font-weight-bold text-primary text-capitalize align-middle">
                    <i class="fas fa-cube mr-1 small text-muted"></i>
                    {{ $modulo }}
                </td>

                {{-- Columnas estándar --}}
                @foreach($estandar as $accion)
                    @php
                        $nombre   = "{$modulo}.{$accion}";
                        $permiso  = $permisos->firstWhere('name', $nombre);
                        $checked  = in_array($nombre, $permisosActivos ?? []) ? 'checked' : '';
                        $colorBg  = match($accion) {
                            'index','show'           => '#e8f5e9',
                            'create','store'         => '#e3f2fd',
                            'edit','update'          => '#fff8e1',
                            'destroy'                => '#ffebee',
                            default                  => '#fff',
                        };
                    @endphp
                    <td class="text-center align-middle" style="background:{{ $colorBg }}">
                        @if($permiso)
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"
                                       class="custom-control-input permiso-check permiso-modulo-{{ $modulo }}"
                                       id="perm_{{ $permiso->id }}"
                                       name="permisos[]"
                                       value="{{ $nombre }}"
                                       {{ $checked }}>
                                <label class="custom-control-label" for="perm_{{ $permiso->id }}"></label>
                            </div>
                        @else
                            <span class="text-light">—</span>
                        @endif
                    </td>
                @endforeach

                {{-- Permisos especiales/custom --}}
                <td class="align-middle">
                    @forelse($especiales as $permiso)
                        @php
                            $accionEsp = explode('.', $permiso->name, 2)[1] ?? $permiso->name;
                            $checkedEsp = in_array($permiso->name, $permisosActivos ?? []) ? 'checked' : '';
                        @endphp
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox"
                                   class="custom-control-input permiso-check permiso-modulo-{{ $modulo }}"
                                   id="perm_{{ $permiso->id }}"
                                   name="permisos[]"
                                   value="{{ $permiso->name }}"
                                   {{ $checkedEsp }}>
                            <label class="custom-control-label small" for="perm_{{ $permiso->id }}">
                                {{ $accionEsp }}
                            </label>
                        </div>
                    @empty
                        <span class="text-muted small">—</span>
                    @endforelse
                </td>

                {{-- Botón "Seleccionar todos del módulo" --}}
                <td class="text-center align-middle">
                    <button type="button"
                            class="btn btn-xs btn-outline-success btn-modulo"
                            data-modulo="{{ $modulo }}"
                            title="Seleccionar todos los permisos de {{ $modulo }}">
                        <i class="fas fa-check-double"></i>
                    </button>
                    <button type="button"
                            class="btn btn-xs btn-outline-secondary btn-modulo-limpiar"
                            data-modulo="{{ $modulo }}"
                            title="Deseleccionar todos">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- JS de la matriz --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const actualizarContador = () => {
        const total = document.querySelectorAll('.permiso-check:checked').length;
        document.getElementById('contador-permisos').textContent = total;
    };

    // Seleccionar / deseleccionar todo el módulo
    document.querySelectorAll('.btn-modulo').forEach(btn => {
        btn.addEventListener('click', function () {
            const modulo = this.dataset.modulo;
            document.querySelectorAll(`.permiso-modulo-${modulo}`)
                .forEach(cb => cb.checked = true);
            actualizarContador();
        });
    });

    document.querySelectorAll('.btn-modulo-limpiar').forEach(btn => {
        btn.addEventListener('click', function () {
            const modulo = this.dataset.modulo;
            document.querySelectorAll(`.permiso-modulo-${modulo}`)
                .forEach(cb => cb.checked = false);
            actualizarContador();
        });
    });

    // Seleccionar / deseleccionar todos
    document.getElementById('btn-seleccionar-todo').addEventListener('click', function () {
        document.querySelectorAll('.permiso-check').forEach(cb => cb.checked = true);
        actualizarContador();
    });

    document.getElementById('btn-deseleccionar-todo').addEventListener('click', function () {
        document.querySelectorAll('.permiso-check').forEach(cb => cb.checked = false);
        actualizarContador();
    });

    // Escuchar cambios individuales
    document.querySelectorAll('.permiso-check').forEach(cb => {
        cb.addEventListener('change', actualizarContador);
    });

    // Inicializar contador
    actualizarContador();
});
</script>
