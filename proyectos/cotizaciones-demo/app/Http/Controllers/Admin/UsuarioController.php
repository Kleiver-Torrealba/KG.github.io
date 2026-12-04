<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role_id == 3) {
                return redirect()->route('admin.dashboard')->with('error', 'No tienes permiso para gestionar usuarios.');
            }
            return $next($request);
        });
    }



    /**
     * Mostrar lista de usuarios para eliminar
     */
    public function eliminar()
    {
        $userRole = (int) auth()->user()->role_id;
        $query = User::with('role');

        if ($userRole !== 99) {
            $query->where('role_id', '!=', 99);
        }

        $usuarios = $query->get();
        return view('admin.usuarios.eliminar', compact('usuarios'));
    }

    /**
     * Eliminar usuario por ID
     */
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        // Evitar que el usuario se elimine a sí mismo
        if (auth()->id() == $usuario->id) {
            return redirect()->back()
                ->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $usuario->delete();

        return redirect()->route('admin.usuarios.eliminar')
            ->with('success', 'Usuario eliminado correctamente.');
    }

    /**
     * Guardar un nuevo usuario
     */
    public function store(Request $request)
    {
        // VALIDACIONES
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'telefono' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'role_id'  => 'required|exists:roles,id',
            'numero_vendedor' => 'nullable|string|max:20|unique:users,numero_vendedor',
        ]);

        // CREAR USUARIO
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'telefono' => $request->telefono,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
            'numero_vendedor' => $request->numero_vendedor,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Usuario creado correctamente.');
    }
}
