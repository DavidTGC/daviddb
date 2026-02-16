<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        auth()->user()->hasPermissionTo('ver_clientes') || abort(403);
        $clientes = Cliente::paginate(10);
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        auth()->user()->hasPermissionTo('crear_clientes') || abort(403);
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        auth()->user()->hasPermissionTo('crear_clientes') || abort(403);
        
        $request->validate([
            'nombre' => 'required',
            'email' => 'nullable|email',
            'telefono' => 'nullable',
            'direccion' => 'nullable',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Manejo de imagen
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/clientes'), $nombreImagen);
            $data['imagen'] = 'uploads/clientes/' . $nombreImagen;
        }

        Cliente::create($data);
        return redirect()->route('clientes.index')->with('éxito', 'Cliente creado exitosamente');
    }

    public function edit($id)
    {
        auth()->user()->hasPermissionTo('editar_clientes') || abort(403);
        $cliente = Cliente::find($id);
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        auth()->user()->hasPermissionTo('editar_clientes') || abort(403);
        $cliente = Cliente::findOrFail($id);
        
        $cliente = Cliente::find($id);
        
        $request->validate([
            'nombre' => 'required',
            'email' => 'nullable|email',
            'telefono' => 'nullable',
            'direccion' => 'nullable',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Manejo de imagen
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior
            if ($cliente->imagen && file_exists(public_path($cliente->imagen))) {
                unlink(public_path($cliente->imagen));
            }
            
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/clientes'), $nombreImagen);
            $data['imagen'] = 'uploads/clientes/' . $nombreImagen;
        }

        $cliente->update($data);
        return redirect()->route('clientes.index')->with('éxito', 'Cliente actualizado exitosamente');
    }

    public function destroy($id)
    {
        auth()->user()->hasPermissionTo('eliminar_clientes') || abort(403);
        $cliente = Cliente::findOrFail($id);
        
        // Eliminar imagen
        if ($cliente->imagen && file_exists(public_path($cliente->imagen))) {
            unlink(public_path($cliente->imagen));
        }
        
        $cliente->delete();
        return redirect()->route('clientes.index')->with('éxito', 'Cliente eliminado exitosamente');
    }
}