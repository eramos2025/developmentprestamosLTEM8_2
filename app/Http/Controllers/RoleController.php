<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    // Roles del sistema que NO se pueden eliminar ni renombrar
    private const ROLES_PROTEGIDOS = [
        'ADMINISTRADOR',
        'SUPERVISOR',
        'ASISTENTE',
        'AGENTE',
        'ANALISTA',
    ];

    public function __construct()
    {
        $this->middleware('permission:roles.index')->only('index');
        $this->middleware('permission:roles.show')->only('show');
        $this->middleware('permission:roles.create|roles.store')->only(['create', 'store']);
        $this->middleware('permission:roles.edit|roles.update')->only(['edit', 'update']);
        $this->middleware('permission:roles.destroy')->only('destroy');
    }

    // ── INDEX ─────────────────────────────────────────────────────────────────

    public function index()
    {
        $roles = Role::withCount(['permissions', 'users'])
            ->orderBy('id')
            ->get()
            ->map(function ($role) {
                $role->protegido = in_array($role->name, self::ROLES_PROTEGIDOS);
                return $role;
            });

        $totalPermisos = Permission::count();
        $totalUsuarios = User::count();

        return view('admin.roles.index', compact('roles', 'totalPermisos', 'totalUsuarios'));
    }

    // ── CREATE ────────────────────────────────────────────────────────────────

    public function create()
    {
        $permisosAgrupados = $this->getPermisosAgrupados();
        return view('admin.roles.create', compact('permisosAgrupados'));
    }

    // ── STORE ─────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100|unique:roles,name',
            'permisos'   => 'nullable|array',
            'permisos.*' => 'exists:permissions,name',
        ]);

        try {
            $role = Role::create(['name' => strtoupper(trim($request->name))]);

            if ($request->filled('permisos')) {
                $role->syncPermissions($request->permisos);
            }

            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            Log::info("Rol creado: {$role->name}", ['admin' => auth()->id()]);

            return redirect()->route('admin.roles.index')
                ->with('mensaje', "Rol {$role->name} creado correctamente.")
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al crear rol: ' . $e->getMessage());
            return back()->withInput()
                ->with('mensaje', 'Error al crear el rol.')
                ->with('icono', 'error');
        }
    }

    // ── SHOW ──────────────────────────────────────────────────────────────────

    public function show(string $id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        $permisosAgrupados = $role->permissions
            ->sortBy('id')
            ->groupBy(fn($p) => explode('.', $p->name)[0]);
            //->sortKeys();

        $usuarios = User::role($role->name)
            ->with('sede')
            ->orderBy('name')
            ->get();

        $protegido           = in_array($role->name, self::ROLES_PROTEGIDOS);
        $totalPermisosGlobal = Permission::count();
        $cobertura           = $totalPermisosGlobal > 0
            ? round(($role->permissions->count() / $totalPermisosGlobal) * 100)
            : 0;

        return view('admin.roles.show', compact(
            'role', 'permisosAgrupados', 'usuarios',
            'protegido', 'cobertura', 'totalPermisosGlobal'
        ));
    }

    // ── EDIT ──────────────────────────────────────────────────────────────────

    public function edit(string $id)
    {
        $role              = Role::with('permissions')->findOrFail($id);
        $permisosActivos   = $role->permissions->pluck('name')->toArray();
        $permisosAgrupados = $this->getPermisosAgrupados();
        $protegido         = in_array($role->name, self::ROLES_PROTEGIDOS);

        return view('admin.roles.edit', compact(
            'role', 'permisosAgrupados', 'permisosActivos', 'protegido'
        ));
    }

    // ── UPDATE ────────────────────────────────────────────────────────────────

    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name'       => 'required|string|max:100|unique:roles,name,' . $id,
            'permisos'   => 'nullable|array',
            'permisos.*' => 'exists:permissions,name',
        ]);

        try {
            $nombreAnterior = $role->name;

            // Solo cambiar nombre si NO es un rol protegido del sistema
            if (! in_array($role->name, self::ROLES_PROTEGIDOS)) {
                $role->name = strtoupper(trim($request->name));
                $role->save();
            }

            // Sincronizar permisos siempre (incluso en roles protegidos)
            $role->syncPermissions($request->permisos ?? []);

            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            Log::info("Rol actualizado: {$nombreAnterior} → {$role->name}", ['admin' => auth()->id()]);

            return redirect()->route('admin.roles.index')
                ->with('mensaje', "Rol {$role->name} actualizado correctamente.")
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al actualizar rol: ' . $e->getMessage());
            return back()->withInput()
                ->with('mensaje', 'Error al actualizar el rol.')
                ->with('icono', 'error');
        }
    }

    // ── DESTROY ───────────────────────────────────────────────────────────────

    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        if (in_array($role->name, self::ROLES_PROTEGIDOS)) {
            return back()
                ->with('mensaje', "El rol '{$role->name}' es un rol del sistema y no puede eliminarse.")
                ->with('icono', 'warning');
        }

        if ($role->users()->count() > 0) {
            return back()
                ->with('mensaje', "No se puede eliminar el rol '{$role->name}' porque tiene usuarios asignados.")
                ->with('icono', 'warning');
        }

        try {
            $nombre = $role->name;
            $role->delete();

            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            Log::info("Rol eliminado: {$nombre}", ['admin' => auth()->id()]);

            return redirect()->route('admin.roles.index')
                ->with('mensaje', "Rol {$nombre} eliminado correctamente.")
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al eliminar rol: ' . $e->getMessage());
            return back()
                ->with('mensaje', 'Error al eliminar el rol.')
                ->with('icono', 'error');
        }
    }

    // ── HELPER ────────────────────────────────────────────────────────────────

    private function getPermisosAgrupados(): \Illuminate\Support\Collection
    {
        return Permission::orderBy('name')
            ->get()
            ->groupBy(fn($p) => explode('.', $p->name)[0])
            ->sortBy(fn($permisos) => $permisos->min('id'));
            // ->sortKeys();
    }
}
