<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        auth()->user()->hasPermissionTo('ver_productos') || abort(403);
        $productos = Producto::paginate(10);
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        auth()->user()->hasPermissionTo('crear_productos') || abort(403);
        return view('productos.create');
    }

    public function store(Request $request)
    {
        auth()->user()->hasPermissionTo('crear_productos') || abort(403);
        
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|numeric',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documento' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = $request->all();

        // Manejo de imagen
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/productos'), $nombreImagen);
            $data['imagen'] = 'uploads/productos/' . $nombreImagen;
        }

        // Manejo de documento PDF
        if ($request->hasFile('documento')) {
            $documento = $request->file('documento');
            $nombreDoc = time() . '_' . $documento->getClientOriginalName();
            $documento->move(public_path('uploads/documentos'), $nombreDoc);
            $data['documento'] = 'uploads/documentos/' . $nombreDoc;
        }

        Producto::create($data);
        return redirect()->route('productos.index')->with('éxito', 'Producto creado exitosamente');
    }

    public function edit($id)
    {
        auth()->user()->hasPermissionTo('editar_productos') || abort(403);
        $producto = Producto::find($id);
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, $id)
    {
        auth()->user()->hasPermissionTo('editar_productos') || abort(403);
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|numeric',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documento' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = $request->all();

        // Manejo de imagen
        if ($request->hasFile('imagen')) {
            if ($producto->imagen && file_exists(public_path($producto->imagen))) {
                unlink(public_path($producto->imagen));
            }
            
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $imagen->move(public_path('uploads/productos'), $nombreImagen);
            $data['imagen'] = 'uploads/productos/' . $nombreImagen;
        }

        // Manejo de documento PDF
        if ($request->hasFile('documento')) {
            if ($producto->documento && file_exists(public_path($producto->documento))) {
                unlink(public_path($producto->documento));
            }
            
            $documento = $request->file('documento');
            $nombreDoc = time() . '_' . $documento->getClientOriginalName();
            $documento->move(public_path('uploads/documentos'), $nombreDoc);
            $data['documento'] = 'uploads/documentos/' . $nombreDoc;
        }

        $producto->update($data);
        return redirect()->route('productos.index')->with('éxito', 'Producto actualizado exitosamente');
    }

    public function destroy($id)
    {
        auth()->user()->hasPermissionTo('eliminar_productos') || abort(403);
        $producto = Producto::findOrFail($id);
        
        // Eliminar imagen
        if ($producto->imagen && file_exists(public_path($producto->imagen))) {
            unlink(public_path($producto->imagen));
        }
        
        // Eliminar documento
        if ($producto->documento && file_exists(public_path($producto->documento))) {
            unlink(public_path($producto->documento));
        }
        
        $producto->delete();
        return redirect()->route('productos.index')->with('éxito', 'Producto eliminado exitosamente');
    }
}