<?php

namespace App\Http\Controllers;

use App\Models\Sede;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SedeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sedes.index')->only('index');
        $this->middleware('permission:sedes.show')->only('show');
        $this->middleware('permission:sedes.create|sedes.store')->only(['create', 'store']);
        $this->middleware('permission:sedes.edit|sedes.update')->only(['edit', 'update']);
        $this->middleware('permission:sedes.destroy')->only('destroy');
    }

    public function index()
    {
        $sedes = Sede::orderBy('codigo')->paginate(15);
        return view('admin.sedes.index', compact('sedes'));
    }

    public function create()
    {
        return view('admin.sedes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'      => 'required|string|max:20|unique:sedes,codigo',
            'nombre'      => 'required|string|max:200',
            'direccion'   => 'nullable|string|max:300',
            'telefono'    => 'nullable|string|max:30',
            'responsable' => 'nullable|string|max:200',
            'activo'      => 'boolean',
        ]);

        try {
            $sede = Sede::create([
                'codigo'      => strtoupper($request->codigo),
                'nombre'      => $request->nombre,
                'direccion'   => $request->direccion,
                'telefono'    => $request->telefono,
                'responsable' => $request->responsable,
                'activo'      => $request->has('activo'),
            ]);

            Log::info("Sede creada: {$sede->codigo} - {$sede->nombre}", ['user' => auth()->id()]);

            return redirect()->route('admin.sedes.index')
                ->with('mensaje', 'Sede creada correctamente.')
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al crear sede: ' . $e->getMessage());
            return back()->withInput()
                ->with('mensaje', 'Error al crear la sede.')
                ->with('icono', 'error');
        }
    }

    public function show(Sede $sede)
    {
        $sede->load('usuarios');
        return view('admin.sedes.show', compact('sede'));
    }

    public function edit(Sede $sede)
    {
        return view('admin.sedes.edit', compact('sede'));
    }

    public function update(Request $request, Sede $sede)
    {
        $request->validate([
            'codigo'      => 'required|string|max:20|unique:sedes,codigo,' . $sede->id,
            'nombre'      => 'required|string|max:200',
            'direccion'   => 'nullable|string|max:300',
            'telefono'    => 'nullable|string|max:30',
            'responsable' => 'nullable|string|max:200',
        ]);

        try {
            $sede->update([
                'codigo'      => strtoupper($request->codigo),
                'nombre'      => $request->nombre,
                'direccion'   => $request->direccion,
                'telefono'    => $request->telefono,
                'responsable' => $request->responsable,
                'activo'      => $request->has('activo'),
            ]);

            Log::info("Sede actualizada: {$sede->codigo}", ['user' => auth()->id()]);

            return redirect()->route('admin.sedes.index')
                ->with('mensaje', 'Sede actualizada correctamente.')
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al actualizar sede: ' . $e->getMessage());
            return back()->withInput()
                ->with('mensaje', 'Error al actualizar la sede.')
                ->with('icono', 'error');
        }
    }

    public function destroy(Sede $sede)
    {
        try {
            // Verificar si la sede tiene usuarios asignados
            if ($sede->usuarios()->count() > 0) {
                return back()
                    ->with('mensaje', 'No se puede eliminar la sede porque tiene usuarios asignados.')
                    ->with('icono', 'warning');
            }

            $codigo = $sede->codigo;
            $sede->delete();

            Log::info("Sede eliminada: {$codigo}", ['user' => auth()->id()]);

            return redirect()->route('admin.sedes.index')
                ->with('mensaje', 'Sede eliminada correctamente.')
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al eliminar sede: ' . $e->getMessage());
            return back()
                ->with('mensaje', 'Error al eliminar la sede.')
                ->with('icono', 'error');
        }
    }
}
