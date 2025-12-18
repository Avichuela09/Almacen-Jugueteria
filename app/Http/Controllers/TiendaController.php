<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;
use App\Models\Categoria;

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        $query = Articulo::query();

        if ($request->has('buscar')) {
            $busqueda = $request->get('buscar');
            $query->where('nombre', 'like', '%' . $busqueda . '%')
                  ->orWhere('descripcion', 'like', '%' . $busqueda . '%');
        }
        if ($request->has('categoria')) {
            $query->where('categoria_id', $request->get('categoria'));
        }

        $articulos = $query->paginate(8); 

        $categorias = \App\Models\Categoria::all();

        return view('tienda.index', compact('articulos', 'categorias'));
    }
}