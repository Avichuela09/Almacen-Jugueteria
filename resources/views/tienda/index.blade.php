@extends('layouts.tienda')

@section('content')

<div class="container mx-auto px-6 py-8">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        
        <h2 class="text-3xl font-bold text-gray-800">
            Nuestros Juguetes 
        </h2>
        
        <form action="{{ route('tienda.index') }}" method="GET" class="w-full md:w-auto flex shadow-sm">
            <input 
                type="text" 
                name="buscar" 
                value="{{ request('buscar') }}"
                placeholder="Buscar juguete..." 
                class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:border-purple-500 text-sm"
            >
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-r-lg hover:bg-purple-700 transition">
                🔍
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        
        @forelse($articulos as $articulo)
       <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            
            <div class="relative h-56 bg-gray-50 flex items-center justify-center overflow-hidden">
                @if($articulo->imagen)
                    <img 
                        src="{{ asset('storage/' . $articulo->imagen) }}" 
                        alt="{{ $articulo->nombre }}" 
                        class="w-full h-full object-cover object-center"
                    >
                @else
                    <span class="text-6xl">🧸</span>
                @endif

                @if($articulo->stock < 5)
                    <span class="absolute top-3 right-3 bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-full border border-red-200 z-10">
                        ¡Últimos {{ $articulo->stock }}!
                    </span>
                @endif
            </div>

            <div class="p-5 flex-1 flex flex-col">
                <p class="text-xs text-purple-600 font-bold uppercase tracking-wider mb-1">
                    {{ $articulo->categoria ? $articulo->categoria->nombre : 'General' }}
                </p>
                
                <h3 class="text-lg font-bold text-gray-800 mb-2 leading-tight">
                    {{ $articulo->nombre }}
                </h3>
                
                <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-1">
                    {{ Str::limit($articulo->descripcion, 50) }}
                </p>
                
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
                    <div class="flex flex-col">
                        <span class="text-xs text-gray-400">Precio</span>
                        <span class="text-xl font-bold text-gray-900">${{ number_format($articulo->precio, 2) }}</span>
                    </div>
                    
                    <a href="{{ route('carrito.agregar', $articulo->id) }}" class="flex items-center justify-center w-10 h-10 bg-purple-100 rounded-full text-purple-600 hover:bg-purple-600 hover:text-white transition shadow-sm" title="Agregar al carrito">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </a>
                </div>
            </div>
        </div> 
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No encontramos juguetes con ese nombre </p>
                <a href="{{ route('tienda.index') }}" class="text-purple-600 hover:underline mt-2 block">Ver todos los juguetes</a>
            </div>
        @endforelse

    </div>

    <div class="mt-12">
        {{ $articulos->links() }}
    </div>

</div>
@endsection