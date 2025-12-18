@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center p-6 bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md overflow-hidden">
        
        {{-- Encabezado Morado --}}
        <div class="px-6 py-4 bg-purple-600">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                Cambiar Contraseña
            </h2>
            <p class="text-purple-200 text-sm mt-1"></p>
        </div>

        <div class="px-6 py-8">
            {{-- Mensaje de éxito si existe --}}
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600 bg-green-100 border border-green-200 rounded-lg p-3">
                    ✅ {{ session('status') }}
                </div>
            @endif

            {{-- Formulario --}}
            <form method="POST" action="{{ route('perfil.update') }}">
                @csrf

                {{-- 1. Nueva Contraseña --}}
                <div class="mb-6">
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Nueva Contraseña
                    </label>
                    <input type="password" 
                           name="password" 
                           class="block w-full px-4 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-300 rounded-lg focus:border-purple-400 focus:bg-white focus:outline-none focus:shadow-outline-purple transition-colors duration-200"
                           placeholder="Mínimo 8 caracteres"
                           required>
                    @error('password')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                {{-- 2. Repetir Contraseña --}}
                <div class="mb-8">
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Repetir Contraseña
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="block w-full px-4 py-2 text-sm text-gray-700 bg-gray-50 border border-gray-300 rounded-lg focus:border-purple-400 focus:bg-white focus:outline-none focus:shadow-outline-purple transition-colors duration-200"
                           placeholder="Vuelve a escribirla"
                           required>
                </div>

                {{-- Botones de Acción --}}
                <div class="flex items-center justify-between gap-4">
                    {{-- Botón Cancelar (regresa a la página anterior) --}}
                    <a href="{{ url()->previous() }}" 
                       class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-transparent rounded-lg hover:bg-gray-200 focus:outline-none focus:shadow-outline-gray">
                        Cancelar
                    </a>

                    {{-- Botón Guardar --}}
                    <button type="submit"
                            class="px-6 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Actualizar Contraseña 
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection