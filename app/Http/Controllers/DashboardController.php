<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;
use App\Models\User;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. TARJETAS SUPERIORES
        $totalJuguetes = Articulo::count();
        
        $valorInventario = Articulo::all()->sum(function($articulo) {
            return $articulo->precio * $articulo->stock;
        });

        $totalVentas = DetalleVenta::sum('cantidad');

        $totalClientes = User::where('role', '!=', 'admin')->count();

       // 2. GRAFICA 1: BARRAS (Top 5)
$topProductosData = DetalleVenta::select('articulo_id', DB::raw('SUM(cantidad) as total'))
    ->groupBy('articulo_id')
    ->orderByDesc('total')
    ->take(5)
    ->with(['articulo' => function ($query) {
        $query->withTrashed(); // <--- ESTA ES LA CLAVE
    }])
    ->get();

        $nombresGrafico = $topProductosData->map(fn($item) => $item->articulo->nombre ?? 'Desconocido');
        $datosGrafico = $topProductosData->pluck('total');

        // Producto Estrella
        $productoEstrella = $topProductosData->first();
        $nombreEstrella = $productoEstrella ? $productoEstrella->articulo->nombre : 'Ninguno';
        $ventasEstrella = $datosGrafico->isNotEmpty() ? $datosGrafico->first() : 0;


        // 3. GRÁFICA 2: PASTEL (Categorías) - ¡AQUÍ ESTABA EL ERROR! 🥧
        $catData = DetalleVenta::join('articulos', 'detalle_ventas.articulo_id', '=', 'articulos.id')
            ->join('categorias', 'articulos.categoria_id', '=', 'categorias.id')
            ->select('categorias.nombre', DB::raw('SUM(detalle_ventas.cantidad) as total'))
            ->groupBy('categorias.nombre')
            ->get();

        $catNombres = $catData->pluck('nombre');
        
        $catVentas = $catData->pluck('total');

        // 4. TABLA INFERIOR
        $ultimosJuguetes = Articulo::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalJuguetes', 
            'valorInventario', 
            'totalVentas',
            'totalClientes',
            'nombresGrafico', 
            'datosGrafico',
            'catNombres', 
            'catVentas', 
            'ultimosJuguetes',
            'nombreEstrella',
            'ventasEstrella',
            'productoEstrella'
        ));
    }
public function exportarExcel()
    {
        
        // Métricas Generales
        $totalJuguetes = \App\Models\Articulo::count();
        $valorInventario = \App\Models\Articulo::sum(\Illuminate\Support\Facades\DB::raw('precio * stock'));
        $ventasTotales = \App\Models\DetalleVenta::sum('cantidad');
        $clientesRegistrados = \App\Models\User::where('role', 'cliente')->count();

        // Producto Estrella
        $productoEstrellaData = \App\Models\DetalleVenta::select('articulo_id', \Illuminate\Support\Facades\DB::raw('SUM(cantidad) as total'))
            ->groupBy('articulo_id')
            ->orderByDesc('total')
            ->with(['articulo' => function ($q) { $q->withTrashed(); }])
            ->first();
        
        $nombreEstrella = $productoEstrellaData && $productoEstrellaData->articulo 
            ? $productoEstrellaData->articulo->nombre 
            : 'Ninguno';

        // Top 5 Productos
        $topProductos = \App\Models\DetalleVenta::select('articulo_id', \Illuminate\Support\Facades\DB::raw('SUM(cantidad) as total'))
            ->groupBy('articulo_id')
            ->orderByDesc('total')
            ->take(5)
            ->with(['articulo' => function ($q) { $q->withTrashed(); }])
            ->get();

        // 2. GENERACIÓN DEL ARCHIVO (CSV)
        $fileName = 'Reporte_Ejecutivo_' . date('d-m-Y_H-i') . '.csv';
        
        $headers = array(
            "Content-type"        => "text/csv; charset=UTF-8", // UTF-8 para acentos
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        
        $callback = function() use ($totalJuguetes, $valorInventario, $ventasTotales, $clientesRegistrados, $nombreEstrella, $productoEstrellaData, $topProductos) {
            $file = fopen('php://output', 'w');
            
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['REPORTE JUGUETERIA']);
            fputcsv($file, ['Fecha de generación', date('d/m/Y')]);
            fputcsv($file, []); // Línea vacía

            fputcsv($file, ['MÉTRICAS GENERALES ']);
            fputcsv($file, ['Total de Juguetes', $totalJuguetes]);
            fputcsv($file, ['Valor del Inventario', '$' . number_format($valorInventario, 2)]);
            fputcsv($file, ['Ventas Totales (Unidades)', $ventasTotales]);
            fputcsv($file, ['Clientes Registrados', $clientesRegistrados]);
            fputcsv($file, []); // Línea vacía

            fputcsv($file, ['PRODUCTO ESTRELLA ']);
            fputcsv($file, ['Nombre', $nombreEstrella]);
            fputcsv($file, ['Total Vendidos', $productoEstrellaData ? $productoEstrellaData->total : 0]);
            fputcsv($file, []); // Línea vacía

            fputcsv($file, ['TOP 5 JUGUETES MÁS VENDIDOS ']);
            fputcsv($file, ['Nombre del Juguete', 'Unidades Vendidas']);
            
            foreach ($topProductos as $item) {
                fputcsv($file, [
                    $item->articulo ? $item->articulo->nombre : 'Eliminado',
                    $item->total
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}