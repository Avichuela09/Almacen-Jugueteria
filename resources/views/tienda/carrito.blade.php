@extends('layouts.tienda')

@section('content')
<div class="container mx-auto px-6 py-8">
    
    <h2 class="text-3xl font-bold text-gray-800 mb-8 flex items-center gap-3">
        Tu Carrito de Compras 
    </h2>

    @if(isset($carrito) && count($carrito) > 0)
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 uppercase text-xs font-bold tracking-wider border-b border-gray-200">
                        <th class="px-6 py-4">Juguete</th>
                        <th class="px-6 py-4 text-center">Precio</th>
                        <th class="px-6 py-4 text-center">Cantidad</th>
                        <th class="px-6 py-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php $total = 0; @endphp
                    @foreach($carrito as $id => $item)
                        @php 
                            $subtotal = $item['precio'] * $item['cantidad']; 
                            $total += $subtotal; 
                        @endphp
                        <tr>
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded-lg overflow-hidden border border-gray-200 bg-white flex items-center justify-center flex-shrink-0">
                                        @if(!empty($item['imagen']))
                                            <img src="{{ asset('storage/' . $item['imagen']) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-2xl"></span>
                                        @endif
                                    </div>
                                    <span class="font-semibold text-gray-700 text-lg">
                                        {{ $item['nombre'] }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center text-gray-600">
                                ${{ number_format($item['precio'], 2) }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-block bg-gray-100 text-gray-800 font-bold py-1 px-3 rounded-full text-sm border border-gray-200">
                                    {{ $item['cantidad'] }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right font-bold text-gray-800 text-lg">
                                ${{ number_format($subtotal, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-end gap-6 bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
            
            <a href="{{ route('carrito.vaciar') }}" class="text-red-500 hover:text-red-700 text-sm font-semibold flex items-center gap-2 transition bg-red-50 px-4 py-2 rounded-lg hover:bg-red-100 border border-transparent hover:border-red-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                Vaciar Carrito
            </a>

            <div class="flex flex-col items-end gap-4 w-full md:w-auto">
                <div class="text-2xl text-gray-800">
                    Total a Pagar: <span class="font-bold text-purple-600 text-3xl ml-2">${{ number_format($total, 2) }}</span>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 w-full">
                    <a href="{{ route('tienda.index') }}" class="px-6 py-3 text-center border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                        Seguir Comprando
                    </a>
                    
                    <a href="{{ route('carrito.pagar') }}" class="px-8 py-3 text-center bg-purple-600 text-white font-bold rounded-lg shadow-lg hover:bg-purple-700 transition flex items-center justify-center gap-2">
                        <span>¡Pagar Ahora!</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </a>
                </div>
            </div>
        </div>

    @else
        <div class="text-center py-24 bg-gray-50 rounded-2xl border border-gray-200 border-dashed">
            <div class="w-24 h-24 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="text-5xl">🛒</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">Tu carrito está vacío</h3>
            <a href="{{ route('tienda.index') }}" class="inline-block px-8 py-3 bg-purple-600 text-white font-bold rounded-full hover:bg-purple-700 transition shadow-lg">
                Ver Catálogo de Juguetes
            </a>
        </div>
    @endif

</div>
@endsection