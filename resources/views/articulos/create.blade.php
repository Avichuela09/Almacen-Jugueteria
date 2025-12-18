@extends('layouts.app')

@section('content')
<div class="container px-6 mx-auto">
    
    <h2 class="my-6 text-2xl font-semibold text-gray-700">
        Agregar Nuevo Juguete 🧸
    </h2>

    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md border border-gray-200">
        
        <form action="/articulos/guardar" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="block text-sm">
                <span class="text-gray-700">Nombre del Juguete</span>
                <input 
                    name="nombre"
                    class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" 
                    placeholder="Ej: Buzz Lightyear"
                    required
                />
            </label>

            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Descripción</span>
                <textarea 
                    name="descripcion"
                    class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-textarea" 
                    rows="3" 
                    placeholder="Detalles del juguete..."></textarea>
            </label>

            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Categoría</span>
                <select 
                    name="categoria_id"
                    class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-select">
                    <option value="" disabled selected>-- Selecciona una opción --</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
            </label>

            <div class="flex flex-col md:flex-row gap-4 mt-4">
                <label class="block text-sm w-full md:w-1/2">
                    <span class="text-gray-700">Precio ($)</span>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="precio"
                        class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" 
                        placeholder="0.00"
                        required
                    />
                </label>

                <label class="block text-sm w-full md:w-1/2">
                    <span class="text-gray-700">Stock (Cantidad)</span>
                    <input 
                        type="number" 
                        name="stock"
                        class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" 
                        placeholder="0"
                        required
                    />
                </label>
                <label class="block mt-4 text-sm">
    <span class="text-gray-700">Foto del Juguete 📸</span>
    <input 
        type="file" 
        name="imagen"
        accept="image/*"
        class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border border-gray-300 rounded-md focus:border-purple-400 focus:outline-none px-3 py-2"
    />
</label>
            </div>
            <div class="flex mt-6 text-sm">
                <button type="submit" class="px-4 py-2 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Guardar Juguete
                </button>
                
                <a href="/articulos" class="ml-4 px-4 py-2 font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg hover:bg-gray-100 focus:outline-none focus:shadow-outline-gray">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>
@endsection