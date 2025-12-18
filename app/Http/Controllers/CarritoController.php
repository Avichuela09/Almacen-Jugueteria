<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articulo;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class CarritoController extends Controller
{
    // 1. Agregar un juguete al carrito
    public function agregar($id)
    {
        $articulo = Articulo::find($id);

        if(!$articulo) {
            return redirect()->back()->with('error', 'Juguete no encontrado');
        }

        $carrito = session()->get('carrito', []);

        if(isset($carrito[$id])) {
            $carrito[$id]['cantidad']++;
        } else {
            $carrito[$id] = [
                "nombre" => $articulo->nombre,
                "cantidad" => 1,
                "precio" => $articulo->precio,
                "imagen" => $articulo->imagen
            ];
        }

        session()->put('carrito', $carrito);

        return redirect()->back()->with('success', '¡Juguete agregado al carrito!');
    }

    // 2. Ver qué hay en el carrito
    public function ver()
    {
        $carrito = session()->get('carrito', []);
        return view('tienda.carrito', compact('carrito'));
    }

    // 3. Vaciar carrito
    public function vaciar()
    {
        session()->forget('carrito');
        return redirect()->back();
    }
    
    // 4. Procesar la Compra (Restar Stock y Generar Ticket PDF)
    public function pagar()
    {
        $carrito = session()->get('carrito');
        
        if(!$carrito) {
            return redirect()->back()->with('error', 'El carrito está vacío');
        }

        // 1. Calculamos el total
        $total = 0;
        foreach($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        // 2. GUARDAMOS LA VENTA
        DB::transaction(function () use ($carrito, $total) {
            
            // A) Crear la Venta
            $venta = Venta::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'fecha' => now()
            ]);

            // B) Guardar detalles y descontar stock
            foreach($carrito as $id => $item) {
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'articulo_id' => $id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio']
                ]);

                $articulo = Articulo::find($id);
                if($articulo) {
                    $articulo->decrement('stock', $item['cantidad']);
                }
            }
        });

        // 3. Generamos la Vista del Ticket (HTML)
        $content = view('tienda.ticket', compact('carrito', 'total'))->render();
        
        // 4. Vaciamos el carrito
        session()->forget('carrito');

        // 5. ¡CONVERTIMOS A PDF
        $html2pdf = new Html2Pdf();
        $html2pdf->writeHTML($content);
        return $html2pdf->output('ticket_venta.pdf');
    }
}