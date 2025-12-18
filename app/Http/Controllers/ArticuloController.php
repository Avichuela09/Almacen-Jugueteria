<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;
use App\Models\Categoria;
use App\Exports\ArticulosExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
class ArticuloController extends Controller
{ 
//     Muestra la lista de articulos
     
   public function index(Request $request)
    {
        // 1. Iniciamos la consulta
        $query = Articulo::query();

        
        if ($request->has('buscar')) {
            $busqueda = $request->get('buscar');
            $query->where('nombre', 'like', '%' . $busqueda . '%')
                  ->orWhere('descripcion', 'like', '%' . $busqueda . '%');
        }

    
        $articulos = $query->paginate(5); 

        return view('articulos.index', compact('articulos'));
    }

    
//formulario nuevo juguete
    public function create()
    {
        $categorias = Categoria::all();
        return view('articulos.create', compact('categorias'));
    }

    //guardar 
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio'       => 'required|numeric|min:0', 
            'stock'        => 'required|integer|min:0',
            'categoria_id' => 'required',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $datos = $request->except('_token', 'imagen');

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')->store('juguetes', 'public');
        }

        Articulo::create($datos);

        return redirect()->route('articulos.index')->with('success', '¡Juguete creado!');
    }
    //formulario editar juguete 
    public function edit($id)
    {
        $articulo = Articulo::find($id);
        $categorias = Categoria::all();
        return view('articulos.edit', compact('articulo', 'categorias'));
    }

    //actualizar datos juguete
    public function update(Request $request, $id)
    {
        $articulo = Articulo::findOrFail($id);

        $request->validate([
            'nombre' => 'required',
            'precio'      => 'required|numeric|min:0', 
            'stock'       => 'required|integer|min:0',
            'categoria_id' => 'required',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $datos = $request->except('_token', '_method', 'imagen');

        if ($request->hasFile('imagen')) {
            if ($articulo->imagen) {
                Storage::disk('public')->delete($articulo->imagen);
            }
            $datos['imagen'] = $request->file('imagen')->store('juguetes', 'public');
        }

        $articulo->update($datos);

        return redirect()->route('articulos.index')->with('success', '¡Juguete actualizado!');
    }
    //eliminar juguete
    public function destroy($id)
    {
        $articulo = Articulo::find($id);
        $articulo->delete();

        return redirect('/articulos');
    }
    // exportar excel
    public function exportarExcel() 
    {
        if(auth()->user()->role !== 'admin') {
        abort(403, 'Acceso Denegado: Solo el Administrador puede exportar datos.');
        }
        return Excel::download(new ArticulosExport, 'inventario_juguetes.xlsx');
    }
    // Muestra la vista con solo los artículos eliminados
    public function papelera()
    {
        // 'onlyTrashed' 
        $articulosBorrados = \App\Models\Articulo::onlyTrashed()->get();
        
        return view('articulos.papelera', compact('articulosBorrados'));
    }

    // Busca el artículo (incluso si está borrado) y lo restaura
    public function restaurar($id)
    {
        //permite buscar entre los eliminados
        $articulo = \App\Models\Articulo::withTrashed()->find($id);

        if ($articulo) {
            $articulo->restore(); 
            return redirect()->route('articulos.index')->with('success', '¡El artículo ha revivido con su historial intacto!'); 
        }

        return back()->with('error', 'No se encontró el artículo');
    }
}