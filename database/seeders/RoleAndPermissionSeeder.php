<?php

namespace Database\Seeders;

use App\Models\Sede;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * ══════════════════════════════════════════════════════════════════════════════
 * RoleAndPermissionSeeder
 * ══════════════════════════════════════════════════════════════════════════════
 *
 * Genera todos los permisos del sistema mapeados desde routes/web.php
 * y los asigna a los 5 roles definidos.
 *
 * ROLES:
 *   ADMINISTRADOR  → Acceso total. Todas las sedes.
 *   SUPERVISOR     → Todo menos Configuraciones. Todas las sedes.
 *   ASISTENTE      → Todo menos Configuraciones, Roles, Usuarios, TiposPrestamos.
 *                    Solo su propia sede.
 *   AGENTE         → Todo menos Configuraciones, Roles, Usuarios, TiposPrestamos,
 *                    Aprobaciones. Solo su propia sede.
 *   ANALISTA       → Solo index + show en todos los módulos. Todas las sedes.
 *
 * EJECUTAR:
 *   php artisan db:seed --class=RoleAndPermissionSeeder
 *
 * NOTA: Ejecutar DESPUÉS de SedeSeeder.
 * ══════════════════════════════════════════════════════════════════════════════
 */
class RoleAndPermissionSeeder extends Seeder
{
    /**
     * ──────────────────────────────────────────────────────────────────────────
     * MAPA COMPLETO DE PERMISOS
     * Fuente: routes/web.php — cada permiso refleja una ruta real del sistema.
     *
     * Formato: 'modulo' => ['accion1', 'accion2', ...]
     * Permiso resultante: "modulo.accion"  →  ej: "clientes.index"
     * ──────────────────────────────────────────────────────────────────────────
     */
    private array $permisosPorModulo = [

        // ── Route::resource('configuraciones', ConfiguracionController::class)
        // ── Acceso exclusivo: ADMINISTRADOR
        'configuraciones' => [
            'index',    // GET    /admin/configuraciones
            'create',   // GET    /admin/configuraciones/create
            'store',    // POST   /admin/configuraciones
            'show',     // GET    /admin/configuraciones/{id}
            'edit',     // GET    /admin/configuraciones/{id}/edit
            'update',   // PUT    /admin/configuraciones/{id}
            'destroy',  // DELETE /admin/configuraciones/{id}
        ],

        // ── Route::resource('sedes', SedeController::class)
        // ── Acceso exclusivo: ADMINISTRADOR
        'sedes' => [
            'index',    // GET    /admin/sedes
            'create',   // GET    /admin/sedes/create
            'store',    // POST   /admin/sedes
            'show',     // GET    /admin/sedes/{id}
            'edit',     // GET    /admin/sedes/{id}/edit
            'update',   // PUT    /admin/sedes/{id}
            'destroy',  // DELETE /admin/sedes/{id}
        ],

        // ── Route::resource('roles', RoleController::class)
        // ── Acceso: ADMINISTRADOR, SUPERVISOR
        'roles' => [
            'index',    // GET    /admin/roles
            'create',   // GET    /admin/roles/create
            'store',    // POST   /admin/roles
            'show',     // GET    /admin/roles/{id}
            'edit',     // GET    /admin/roles/{id}/edit
            'update',   // PUT    /admin/roles/{id}
            'destroy',  // DELETE /admin/roles/{id}
        ],

        // ── Route::resource('usuarios', UsuarioController::class)
        // ── Acceso: ADMINISTRADOR, SUPERVISOR
        'usuarios' => [
            'index',    // GET    /admin/usuarios
            'create',   // GET    /admin/usuarios/create
            'store',    // POST   /admin/usuarios
            'show',     // GET    /admin/usuarios/{id}
            'edit',     // GET    /admin/usuarios/{id}/edit
            'update',   // PUT    /admin/usuarios/{id}
            'destroy',  // DELETE /admin/usuarios/{id}
        ],

        // ── Route::resource('tiposprestamos', TipoPrestamoController::class)
        // ── + Rutas API internas (obtenerFrecuencias, actualizarFrecuencias,
        //      obtenerFrecuenciasHabilitadas) — se protegen con tiposprestamos.ver-api
        // ── Acceso: ADMINISTRADOR, SUPERVISOR
        'tiposprestamos' => [
            'index',    // GET    /admin/tiposprestamos
            'create',   // GET    /admin/tiposprestamos/create
            'store',    // POST   /admin/tiposprestamos
            'show',     // GET    /admin/tiposprestamos/{id}
            'edit',     // GET    /admin/tiposprestamos/{id}/edit
            'update',   // PUT    /admin/tiposprestamos/{id}
            'destroy',  // DELETE /admin/tiposprestamos/{id}
            //'ver-api',  // GET/PUT /admin/api/tiposprestamos/{id}/frecuencias (AJAX)
        ],

        // ── Route::resource('clientes', ClienteController::class)
        // ── + Route::delete('clientes/archivos/{id}', 'deleteArchivo') → clientes.archivo.delete
        // ── Acceso: ADMINISTRADOR, SUPERVISOR, ASISTENTE, AGENTE
        'clientes' => [
            'index',          // GET    /admin/clientes
            'create',         // GET    /admin/clientes/create
            'store',          // POST   /admin/clientes
            'show',           // GET    /admin/clientes/{id}
            'edit',           // GET    /admin/clientes/{id}/edit
            'update',         // PUT    /admin/clientes/{id}
            'destroy',        // DELETE /admin/clientes/{id}
            'archivo.delete', // DELETE /admin/clientes/archivos/{id}
        ],

        // ── Route::resource('inversionistas', InversionistaController::class)
        // ── Acceso: ADMINISTRADOR, SUPERVISOR, ASISTENTE, AGENTE
        'inversionistas' => [
            'index',    // GET    /admin/inversionistas
            'create',   // GET    /admin/inversionistas/create
            'store',    // POST   /admin/inversionistas
            'show',     // GET    /admin/inversionistas/{id}
            'edit',     // GET    /admin/inversionistas/{id}/edit
            'update',   // PUT    /admin/inversionistas/{id}
            'destroy',  // DELETE /admin/inversionistas/{id}
        ],

        // ── Route::resource('prestamos', PrestamoController::class)
        // ── + Rutas especiales:
        //      prestamos.createCalculadora       → GET  /admin/prestamos/calculadora
        //      prestamos.clientes.obtenerClienete → GET  /admin/prestamos/clientes/{id}   (AJAX)
        //      prestamos.inversionistas.obtenerInversionista                              (AJAX)
        //      prestamos.calcular                → POST /admin/prestamos/calcular         (AJAX)
        // ── + Archivos de préstamo:
        //      prestamos.archivos.store / download / destroy
        // ── Acceso: ADMINISTRADOR, SUPERVISOR, ASISTENTE, AGENTE
        'prestamos' => [
            'index',            // GET    /admin/prestamos
            'create',           // GET    /admin/prestamos/create
            'store',            // POST   /admin/prestamos
            'show',             // GET    /admin/prestamos/{id}
            'edit',             // GET    /admin/prestamos/{id}/edit
            'update',           // PUT    /admin/prestamos/{id}
            'destroy',          // DELETE /admin/prestamos/{id}
            'calculadora',      // GET    /admin/prestamos/calculadora
            'ajax',             // AJAX helpers (obtenerCliente, obtenerInversionista, calcular)
            'archivos.store',   // POST   /admin/prestamos/archivos/{prestamo}/store
            'archivos.download',// GET    /admin/prestamos/archivos/{archivo}/download
            'archivos.destroy', // DELETE /admin/prestamos/archivos/{archivo}
        ],

        // ── Route::resource('pagos', PagoController::class)->only([...])
        // ── + Rutas especiales:
        //      pagos.create      → GET  /admin/prestamos/{id}/pagos/{id}/create
        //      pagos.store       → POST /admin/prestamos/{id}/pagos/{id}
        //      pagos.comprobante → GET  /admin/pagos/{id}/comprobante
        //      pagos.anular      → POST /admin/pagos/{id}/anular
        //      pagos.archivos.subir / eliminar
        // ── Acceso: ADMINISTRADOR, SUPERVISOR, ASISTENTE, AGENTE
        'pagos' => [
            'index',            // GET    /admin/pagos
            'show',             // GET    /admin/pagos/{id}
            'edit',             // GET    /admin/pagos/{id}/edit
            'update',           // PUT    /admin/pagos/{id}
            'destroy',          // DELETE /admin/pagos/{id}
            'create',           // GET    /admin/prestamos/{id}/pagos/{id}/create
            'store',            // POST   /admin/prestamos/{id}/pagos/{id}
            'comprobante',      // GET    /admin/pagos/{id}/comprobante
            'anular',           // POST   /admin/pagos/{id}/anular
            'archivos.subir',   // POST   /admin/pagos/{pago}/archivos
            'archivos.eliminar',// DELETE /admin/pagos/{pago}/archivos/{archivo}
        ],

        // ── Route::prefix('aprobaciones')->name('aprobaciones.')
        //      aprobaciones.index / show / asignar / aprobar / rechazar /
        //      cambiar-prioridad / historial / mis-asignados
        // ── Acceso: ADMINISTRADOR, SUPERVISOR, ASISTENTE  (NO AGENTE)
        'aprobaciones' => [
            'index',            // GET  /admin/aprobaciones
            'show',             // GET  /admin/aprobaciones/{id}
            'asignar',          // POST /admin/aprobaciones/{id}/asignar
            'aprobar',          // POST /admin/aprobaciones/{id}/aprobar
            'rechazar',         // POST /admin/aprobaciones/{id}/rechazar
            'cambiar-prioridad',// POST /admin/aprobaciones/{id}/prioridad
            'historial',        // GET  /admin/aprobaciones/historial/todos
            'mis-asignados',    // GET  /admin/aprobaciones/mis/asignados
        ],

    ];

    // ──────────────────────────────────────────────────────────────────────────

    public function run(): void
    {
        // 1. Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Crear todos los permisos
        $this->crearPermisos();

        // 3. Crear roles y asignar permisos
        $this->crearRolAdministrador();
        $this->crearRolSupervisor();
        $this->crearRolAsistente();
        $this->crearRolAgente();
        $this->crearRolAnalista();

        // 4. Crear usuarios de prueba
        $this->crearUsuariosPrueba();
    }

    // ══════════════════════════════════════════════════════════════════════════
    // HELPERS DE CONSTRUCCIÓN DE PERMISOS
    // ══════════════════════════════════════════════════════════════════════════

    /** Retorna el listado plano de TODOS los permisos del sistema */
    private function todosLosPermisos(): array
    {
        $lista = [];
        foreach ($this->permisosPorModulo as $modulo => $acciones) {
            foreach ($acciones as $accion) {
                $lista[] = "{$modulo}.{$accion}";
            }
        }
        return $lista;
    }

    /**
     * Retorna todos los permisos EXCLUYENDO los módulos indicados.
     *
     * @param  string[]  $modulosExcluidos  Ej: ['configuraciones', 'roles']
     */
    private function permisosExcluyendo(array $modulosExcluidos): array
    {
        return array_values(array_filter(
            $this->todosLosPermisos(),
            function (string $permiso) use ($modulosExcluidos): bool {
                foreach ($modulosExcluidos as $modulo) {
                    if (str_starts_with($permiso, "{$modulo}.")) {
                        return false;
                    }
                }
                return true;
            }
        ));
    }

    /**
     * Retorna únicamente los permisos de LECTURA: *.index y *.show
     * de TODOS los módulos. Usado para el rol ANALISTA.
     */
    private function soloLectura(): array
    {
        return array_values(array_filter(
            $this->todosLosPermisos(),
            fn(string $p) => str_ends_with($p, '.index') || str_ends_with($p, '.show')
        ));
    }

    /** Crea en BD todos los permisos que no existan todavía */
    private function crearPermisos(): void
    {
        $total = 0;
        foreach ($this->permisosPorModulo as $modulo => $acciones) {
            foreach ($acciones as $accion) {
                Permission::findOrCreate("{$modulo}.{$accion}");
                $total++;
            }
        }
        $this->command->info("  ✔ {$total} permisos creados/verificados.");
    }

    // ══════════════════════════════════════════════════════════════════════════
    // CREACIÓN DE ROLES
    // ══════════════════════════════════════════════════════════════════════════

    /**
     * ADMINISTRADOR
     * ─────────────
     * Acceso TOTAL a todos los módulos y todas las sedes.
     * sede_id = null  (el SedeScope no lo filtra)
     */
    private function crearRolAdministrador(): void
    {
        $permisos = $this->todosLosPermisos();
        $role     = Role::findOrCreate('ADMINISTRADOR');
        $role->syncPermissions($permisos);

        $this->command->info(
            "  ✔ ADMINISTRADOR  → " . count($permisos) . " permisos  |  Alcance: todas las sedes"
        );
    }

    /**
     * SUPERVISOR
     * ──────────
     * Todo el sistema MENOS el módulo Configuraciones.
     * Todas las sedes.
     */
    private function crearRolSupervisor(): void
    {
        $permisos = $this->permisosExcluyendo(['configuraciones', 'sedes']);
        $role     = Role::findOrCreate('SUPERVISOR');
        $role->syncPermissions($permisos);

        $this->command->info(
            "  ✔ SUPERVISOR     → " . count($permisos) . " permisos  |  Alcance: todas las sedes"
        );
    }

    /**
     * ASISTENTE
     * ─────────
     * Todo MENOS: Configuraciones, Sedes, Roles, Usuarios, TiposPrestamos.
     * SOLO registros de su propia sede (controlado por SedeScope en modelos).
     */
    private function crearRolAsistente(): void
    {
        $permisos = $this->permisosExcluyendo([
            'configuraciones',
            'sedes',
            'roles',
            'usuarios',
            'tiposprestamos',
        ]);
        $role = Role::findOrCreate('ASISTENTE');
        $role->syncPermissions($permisos);

        $this->command->info(
            "  ✔ ASISTENTE      → " . count($permisos) . " permisos  |  Alcance: solo su sede"
        );
    }

    /**
     * AGENTE
     * ──────
     * Todo MENOS: Configuraciones, Sedes, Roles, Usuarios, TiposPrestamos,
     *             Aprobaciones.
     * SOLO registros de su propia sede.
     */
    private function crearRolAgente(): void
    {
        $permisos = $this->permisosExcluyendo([
            'configuraciones',
            'sedes',
            'roles',
            'usuarios',
            'tiposprestamos',
            'aprobaciones',
        ]);
        $role = Role::findOrCreate('AGENTE');
        $role->syncPermissions($permisos);

        $this->command->info(
            "  ✔ AGENTE         → " . count($permisos) . " permisos  |  Alcance: solo su sede"
        );
    }

    /**
     * ANALISTA
     * ────────
     * SOLO permisos de lectura (*.index y *.show) en todos los módulos.
     * Todas las sedes.
     */
    private function crearRolAnalista(): void
    {
        $permisos = $this->soloLectura();
        $role     = Role::findOrCreate('ANALISTA');
        $role->syncPermissions($permisos);

        $this->command->info(
            "  ✔ ANALISTA       → " . count($permisos) . " permisos  |  Alcance: todas las sedes (solo lectura)"
        );
    }

    // ══════════════════════════════════════════════════════════════════════════
    // USUARIOS DE PRUEBA
    // ══════════════════════════════════════════════════════════════════════════

    private function crearUsuariosPrueba(): void
    {
        // Obtener sedes para asignar a Asistente y Agente
        $sedeLima01 = Sede::where('codigo', 'LIMA-01')->first();
        $sedeLima02 = Sede::where('codigo', 'LIMA-02')->first();

        $usuarios = [
            // ── ADMINISTRADOR — sin sede (ve todo) ──────────────────────────
            [
                'name'     => 'Administrador',
                'email'    => 'admin@test.com',
                'password' => Hash::make('12345678'),
                'sede_id'  => null,
                'activo'   => true,
                'role'     => 'ADMINISTRADOR',
            ],
            // ── SUPERVISOR — sin sede (ve todo) ─────────────────────────────
            [
                'name'     => 'Supervisor Test',
                'email'    => 'supervisor@test.com',
                'password' => Hash::make('12345678'),
                'sede_id'  => $sedeLima01?->id, //null,
                'activo'   => true,
                'role'     => 'SUPERVISOR',
            ],
            // ── ASISTENTE — sede Lima Centro ─────────────────────────────────
            [
                'name'     => 'Asistente Lima',
                'email'    => 'asistente@test.com',
                'password' => Hash::make('12345678'),
                'sede_id'  => null, //$sedeLima01?->id,
                'activo'   => true,
                'role'     => 'ASISTENTE',
            ],
            // ── AGENTE — sede Lima Norte ─────────────────────────────────────
            [
                'name'     => 'Agente Lima Norte',
                'email'    => 'agentelimanorte@test.com',
                'password' => Hash::make('12345678'),
                'sede_id'  => $sedeLima02?->id,
                'activo'   => true,
                'role'     => 'AGENTE',
            ],
            // ── AGENTE — sede Lima       ─────────────────────────────────────
            [
                'name'     => 'Agente Lima',
                'email'    => 'agentelima@test.com',
                'password' => Hash::make('12345678'),
                'sede_id'  => $sedeLima01?->id,
                'activo'   => true,
                'role'     => 'AGENTE',
            ],
            // ── ANALISTA — sin sede (solo lectura, ve todo) ──────────────────
            [
                'name'     => 'Analista General',
                'email'    => 'analista@test.com',
                'password' => Hash::make('12345678'),
                'sede_id'  => null,
                'activo'   => true,
                'role'     => 'ANALISTA',
            ],
        ];

        foreach ($usuarios as $datos) {
            $role = $datos['role'];
            unset($datos['role']);

            $user = User::firstOrCreate(
                ['email' => $datos['email']],
                $datos
            );

            $user->syncRoles($role);
        }

        $this->command->newLine();
        $this->command->info('  Usuarios de prueba (password: 12345678):');
        $this->command->table(
            ['Email', 'Rol', 'Sede'],
            [
                ['admin@test.com',      'ADMINISTRADOR', 'Todas las sedes'],
                ['supervisor@test.com', 'SUPERVISOR',    'Todas las sedes'],
                ['asistente@test.com',  'ASISTENTE',     $sedeLima01?->nombre ?? 'Sin sede (crear SedeSeeder primero)'],
                ['agente@test.com',     'AGENTE',        $sedeLima02?->nombre ?? 'Sin sede (crear SedeSeeder primero)'],
                ['analista@test.com',   'ANALISTA',      'Todas las sedes (solo lectura)'],
            ]
        );
    }
}
