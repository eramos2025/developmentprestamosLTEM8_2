<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\Sede;
use Illuminate\Support\Facades\Log;

class UsuarioController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:usuarios.index')->only('index');
        $this->middleware('permission:usuarios.show')->only('show');
        $this->middleware('permission:usuarios.create|usuarios.store')->only(['create', 'store']);
        $this->middleware('permission:usuarios.edit|usuarios.update')->only(['edit', 'update']);
        $this->middleware('permission:usuarios.destroy')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index222()
    {
        //
        //$usuarios = User::all();
        //return view("admin.usuarios.index", compact('usuarios'));

        $usuarios = User::with(['sede', 'roles'])->paginate(15);
        return view('admin.usuarios.index', compact('usuarios'));

    }

    // ✅ DESPUÉS
    public function index(Request $request)
    {
        $query = User::with(['sede', 'roles']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('name', 'like', "%{$buscar}%")
                ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('rol')) {
            $query->role($request->rol);
        }

        if ($request->filled('sede_id')) {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->filled('activo')) {
            $query->where('activo', $request->activo);
        }

        $usuarios = $query->orderBy('name')->paginate(15)->withQueryString();
        $roles    = Role::orderBy('id')->get();
        $sedes    = Sede::activas()->orderBy('nombre')->get();

        return view('admin.usuarios.index', compact('usuarios', 'roles', 'sedes'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Trae todos los Roles
        //$roles = Role::all();
        //return view('admin.usuarios.create', compact('roles'));

        $roles = Role::orderBy('name')->get();
        $sedes = Sede::activas()->orderBy('nombre')->get();
        return view('admin.usuarios.create', compact('roles', 'sedes'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*
        $datos = $request->all();
        return response()->json($datos);
        */

        // Validación
        $request->validate([
            "name"=> "required",
            "email"=> "required|unique:users",
            "password"=> "required|confirmed",
            //-------
            'rod'      => 'required|string|exists:roles,name',
            'sede_id'  => 'nullable|exists:sedes,id',
        ]);

        //Cargamos los datos
        //$usuario = new User();
        //$usuario->name = $request->name;
        //$usuario->email = $request->email;
        //$usuario->password = Hash::make($request->password);
        
        //$usuario->save();

        //$usuario->assignRole($request->rod);

        //Redirige con mensaje de exito!!
        //return redirect()->route('admin.usuarios.index')
        //    ->with('mensaje', 'Usuario guardado correctamente.')
        //    ->with('icono', 'success');

        try {
            $usuario = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'sede_id'  => $request->sede_id,
                'activo'   => true,
            ]);

            $usuario->assignRole($request->rod);

            Log::info("Usuario creado: {$usuario->email} con rol {$request->rod}", ['admin' => auth()->id()]);

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Usuario guardado correctamente.')
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al crear usuario: ' . $e->getMessage());
            return back()->withInput()
                ->with('mensaje', 'Error al crear el usuario.')
                ->with('icono', 'error');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        //$usuario = User::find($id);
        //return view('admin.usuarios.show', compact('usuario'));

        $usuario = User::with(['sede', 'roles', 'permissions'])->findOrFail($id);
        return view('admin.usuarios.show', compact('usuario'));       

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //// Extrae todos los roles
        //$roles = Role::all();
        //// Extrae todos los datos del usuario
        //$usuario = User::find($id);
        //// Manda a la vista edición
        //return view('admin.usuarios.edit', compact('usuario', 'roles'));

        $usuario = User::with('roles')->findOrFail($id);
        $roles   = Role::orderBy('name')->get();
        $sedes   = Sede::activas()->orderBy('nombre')->get();
        return view('admin.usuarios.edit', compact('usuario', 'roles', 'sedes'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update_old(Request $request,  $id)
    {
        //
        /*
        $datos = $request->all();
        return response()->json($datos);
        */
        // Validación
        $request->validate([
            "name"=> "required",
            "email"=> "required|unique:users,email,".$id,
            "password"=> "confirmed"
        ]);

        //Cargamos los datos
        $usuario = User::find($id);
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        
        if($request->filled('password')){

        $usuario->password = Hash::make($request->password);

        }
        
        $usuario->save();

        $usuario->syncRoles($request->rod);

        //Redirige con mensaje de exito!!
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Usuario Modificado correctamente.')
            ->with('icono', 'success');

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'rod'      => 'required|string|exists:roles,name',
            'sede_id'  => 'nullable|exists:sedes,id',
        ]);

        try {
            $usuario = User::findOrFail($id);

            $data = [
                'name'    => $request->name,
                'email'   => $request->email,
                'sede_id' => $request->sede_id,
                'activo'  => $request->has('activo'),
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $usuario->update($data);
            $usuario->syncRoles($request->rod);

            Log::info("Usuario actualizado: {$usuario->email}", ['admin' => auth()->id()]);

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Usuario modificado correctamente.')
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al actualizar usuario: ' . $e->getMessage());
            return back()->withInput()
                ->with('mensaje', 'Error al modificar el usuario.')
                ->with('icono', 'error');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy_old($id)
    {
        //
         User::destroy($id);  

        //Redirige con mensaje de exito!!
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Eliminado correctamente.')
            ->with('icono', 'success');
        
    }

    public function destroy($id)
    {
        try {
            // No permitir eliminarse a sí mismo
            if (auth()->id() == $id) {
                return back()
                    ->with('mensaje', 'No puedes eliminar tu propio usuario.')
                    ->with('icono', 'warning');
            }

            $usuario = User::findOrFail($id);
            $email   = $usuario->email;
            $usuario->delete();

            Log::info("Usuario eliminado: {$email}", ['admin' => auth()->id()]);

            return redirect()->route('admin.usuarios.index')
                ->with('mensaje', 'Usuario eliminado correctamente.')
                ->with('icono', 'success');

        } catch (\Exception $e) {
            Log::error('Error al eliminar usuario: ' . $e->getMessage());
            return back()
                ->with('mensaje', 'Error al eliminar el usuario.')
                ->with('icono', 'error');
        }
    }



}
