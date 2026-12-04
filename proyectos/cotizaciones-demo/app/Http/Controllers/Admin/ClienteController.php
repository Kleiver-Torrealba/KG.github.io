<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::latest()->get()->groupBy(function($item) {
            return $item->cedula ?: \Illuminate\Support\Str::slug($item->nombre);
        });
        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
    }

    public function store(Request $request)
    {
        // Normalizar teléfono (quitar guiones y espacios para validación si es necesario, 
        // pero el usuario lo quiere con guion en BD, así que lo normalizamos a un formato estándar)
        if ($request->has('telefono')) {
            $rawPhone = preg_replace('/[^0-9]/', '', $request->telefono);
            if (strlen($rawPhone) >= 10) {
                $formattedPhone = substr($rawPhone, 0, 4) . '-' . substr($rawPhone, 4);
                $request->merge(['telefono' => $formattedPhone]);
            }
        }

        $request->validate([
            'nombre'    => 'required|string|max:255',
            'cedula'    => [
                'nullable', 
                'string', 
                'max:30',
                Rule::unique('clientes', 'cedula'),
            ],
            'email'     => 'nullable|email|max:255',
            'telefono'  => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9]{4}-[0-9]{7,10}$/', // Formato 0000-0000000
                Rule::unique('clientes', 'telefono'),
            ],
            'estado'    => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:500',
        ], [
            'nombre.required'   => 'El nombre o razón social es obligatorio.',
            'nombre.max'        => 'El nombre no puede superar los 255 caracteres.',
            'cedula.unique'     => '⚠️ Esta cédula o RIF ya está registrado.',
            'email.email'       => 'El correo electrónico no tiene un formato válido.',
            'telefono.required' => 'El número de teléfono es obligatorio.',
            'telefono.unique'   => '⚠️ Este número de teléfono ya está registrado en otro cliente.',
            'telefono.regex'    => 'El formato de teléfono debe ser 0000-0000000.',
            'estado.required'   => 'Debe seleccionar un estado o región.',
            'ubicacion.max'     => 'La dirección no puede superar los 500 caracteres.',
        ]);

        Cliente::create($request->only('nombre', 'cedula', 'email', 'telefono', 'estado', 'ubicacion'));

        return redirect()->route('admin.clientes.index')->with('success', '✅ Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        // Normalizar teléfono
        if ($request->has('telefono')) {
            $rawPhone = preg_replace('/[^0-9]/', '', $request->telefono);
            if (strlen($rawPhone) >= 10) {
                $formattedPhone = substr($rawPhone, 0, 4) . '-' . substr($rawPhone, 4);
                $request->merge(['telefono' => $formattedPhone]);
            }
        }

        $request->validate([
            'nombre'    => 'required|string|max:255',
            'cedula'    => [
                'nullable', 
                'string', 
                'max:30',
                Rule::unique('clientes', 'cedula')->ignore($cliente->id),
            ],
            'email'     => 'nullable|email|max:255',
            'telefono'  => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9]{4}-[0-9]{7,10}$/',
                Rule::unique('clientes', 'telefono')->ignore($cliente->id),
            ],
            'estado'    => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:500',
        ], [
            'nombre.required'   => 'El nombre o razón social es obligatorio.',
            'nombre.max'        => 'El nombre no puede superar los 255 caracteres.',
            'cedula.unique'     => '⚠️ Esta cédula o RIF ya está registrado.',
            'email.email'       => 'El correo electrónico no tiene un formato válido.',
            'telefono.required' => 'El número de teléfono es obligatorio.',
            'telefono.unique'   => '⚠️ Este número de teléfono ya está registrado en otro cliente.',
            'telefono.regex'    => 'El formato de teléfono debe ser 0000-0000000.',
            'estado.required'   => 'Debe seleccionar un estado o región.',
            'ubicacion.max'     => 'La dirección no puede superar los 500 caracteres.',
        ]);

        $cliente->update($request->only('nombre', 'cedula', 'email', 'telefono', 'estado', 'ubicacion'));

        return redirect()->route('admin.clientes.index')->with('success', '✅ Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $user = Auth::user();
        if ($user->role_id == 3) {
            return redirect()->route('admin.clientes.index')
                ->with('error', '⛔ Los vendedores no pueden eliminar clientes.');
        }

        Backup::snapshot($cliente, 'deleted', $user->id, $user->name);

        $cliente->delete();
        return redirect()->route('admin.clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}
