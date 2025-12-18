@extends('layouts.app')

@section('content')
<div class="container grid px-6 mx-auto">
    
    <h2 class="my-6 text-2xl font-semibold text-gray-700">
        Inventario de Juguetería 🧸
    </h2>

   <div class="flex flex-col md:flex-row items-center gap-4 mb-8">
    @if(auth()->user()->role != 'cliente')
    <a href="/articulos/crear" 
       class="px-4 py-2 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
        + Nuevo Juguete
    </a>
    @endif
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('articulos.papelera') }}" 
       class="flex items-center justify-center px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-yellow-500 border border-transparent rounded-lg active:bg-yellow-600 hover:bg-yellow-600 focus:outline-none focus:shadow-outline-yellow">
        <span>Ver Papelera</span>
        <span class="ml-2">🗑️</span>
    </a>
    @endif
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('articulos.excel') }}" 
       class="flex items-center justify-between px-4 py-2 text-sm font-semibold text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green">
        <span>Exportar a Excel</span>
        <span class="ml-2" aria-hidden="true">📊</span>
    </a>
    @endif
</div>
    <div class="w-full overflow-hidden rounded-lg shadow-xs border border-gray-200">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($articulos as $articulo)
                    <tr class="text-gray-700 hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center text-sm">
                                <span class="font-semibold">{{ $articulo->nombre }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ Str::limit($articulo->descripcion, 30) }}
                        </td>
                        <td class="px-4 py-3 text-sm font-bold text-green-600">
                            ${{ number_format($articulo->precio, 2) }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($articulo->stock > 5)
                                <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full">
                                    {{ $articulo->stock }}
                                </span>
                            @else
                                <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full">
                                    {{ $articulo->stock }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-4 text-sm">
                                <a href="/articulos/editar/{{ $articulo->id }}" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg hover:bg-purple-100 focus:outline-none focus:shadow-outline-gray" aria-label="Edit">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                    </svg>
                                </a>
                                @if(auth()->user()->role === 'admin')
                                <form action="/articulos/eliminar/{{ $articulo->id }}" method="POST" onsubmit="return confirm('¿Seguro que quieres borrar este juguete?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-red-600 rounded-lg hover:bg-red-100 focus:outline-none focus:shadow-outline-gray" aria-label="Delete">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t bg-gray-50 text-gray-500">
            {{ $articulos->links() }}
        </div>
    </div>
</div>
@endsection