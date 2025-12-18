@extends('layouts.app')

@section('content')
<div class="container px-6 mx-auto">
    
    <h2 class="my-6 text-2xl font-semibold text-gray-700">
        Editar Juguete
    </h2>

    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md border border-gray-200">
        
        <form action="/articulos/actualizar/{{ $articulo->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <label class="block text-sm">
                <span class="text-gray-700">Nombre del Juguete</span>
                <input 
                    name="nombre"
                    value="{{ $articulo->nombre }}"
                    class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" 
                    required
                />
            </label>

            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Descripción</span>
                <textarea 
                    name="descripcion"
                    class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-textarea" 
                    rows="3">{{ $articulo->descripcion }}</textarea>
            </label>

            <label class="block mt-4 text-sm">
                <span class="text-gray-700">Categoría</span>
                <select 
                    name="categoria_id"
                    class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-select">
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ $articulo->categoria_id == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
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
                        value="{{ $articulo->precio }}"
                        class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" 
                        required
                    />
                </label>

                <label class="block text-sm w-full md:w-1/2">
                    <span class="text-gray-700">Stock</span>
                    <input 
                        type="number" 
                        name="stock"
                        value="{{ $articulo->stock }}"
                        class="block w-full mt-1 text-sm text-gray-700 bg-gray-50 border-gray-300 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" 
                        required
                    />
                </label>
            </div>

    <div class="mb-6">
        <label for="imagen" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
            Imagen del Juguete
        </label>
        
        @if($articulo->imagen)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $articulo->imagen) }}" alt="Imagen actual" class="w-32 h-32 object-cover rounded-lg">
                <p class="text-sm text-gray-500 mt-1">Imagen actual</p>
            </div>
        @endif

        <input type="file" 
               id="imagen" 
               name="imagen" 
               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
               accept="image/*"> {{-- accept="image/*" limita a solo archivos de imagen --}}
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">
        </p>
        @error('imagen')
            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
        @enderror
    </div>

            <div class="flex mt-6 text-sm">
                <button type="submit" class="px-4 py-2 font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Actualizar Juguete
                </button>
                <a href="/articulos" class="ml-4 px-4 py-2 font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg hover:bg-gray-100 focus:outline-none focus:shadow-outline-gray">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>
@endsection