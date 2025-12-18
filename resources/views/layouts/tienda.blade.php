<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juguetería Windmill</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
</head>
<body class="bg-white text-gray-700">

    <nav class="fixed w-full z-50 top-0 py-3 bg-white shadow-sm border-b border-gray-100" x-data="{ open: false }">
        <div class="w-full container mx-auto flex flex-wrap items-center justify-between px-6">
            
            <a href="/" class="flex items-center gap-2 text-xl md:text-2xl font-bold text-gray-800 hover:text-purple-600 transition" title="Ir al Inicio">
                <span class="text-3xl md:text-4xl"></span> 
                <span>Juguetería Windmill</span>
            </a>

            <button @click="open = !open" class="md:hidden p-2 text-gray-600 rounded-lg hover:bg-gray-100 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>

            <div :class="{'hidden': !open, 'block': open}" class="hidden w-full md:flex md:w-auto md:items-center gap-6 mt-4 md:mt-0">
                
                <a href="{{ route('tienda.index') }}" class="block py-2 text-gray-600 hover:text-purple-600 font-medium transition">
                    Tienda
                </a>

                <div class="relative" x-data="{ catOpen: false }">
                    <button @click="catOpen = !catOpen" class="flex items-center gap-1 py-2 text-gray-600 hover:text-purple-600 font-medium transition focus:outline-none">
                        Categorías
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="catOpen" 
                         @click.away="catOpen = false"
                         class="absolute left-0 mt-2 w-56 bg-white rounded-md shadow-xl py-2 border border-gray-100 z-50">
                        
                        @if(isset($categorias))
                            @foreach($categorias as $categoria)
                                <a href="{{ route('tienda.index', ['categoria' => $categoria->id]) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-600">
                                    {{ $categoria->nombre }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>

            </div>

            <div class="hidden md:flex items-center gap-4">
                
                <a href="{{ route('carrito.ver') }}" class="relative p-2 text-gray-600 hover:text-purple-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </a>

                @auth
                    <div class="relative" x-data="{ profileOpen: false }">
                        <button @click="profileOpen = !profileOpen" class="flex items-center gap-2 font-medium text-gray-700 hover:text-purple-600 focus:outline-none">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="profileOpen" @click.away="profileOpen = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-gray-100">
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50">Ir al Dashboard</a>
                            @endif
                            <a href="{{ route('perfil.password') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50">
                                Cambiar Contraseña 
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-full hover:bg-purple-700 transition">Ingresar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mt-20"> 
        @yield('content')
    </main>

    <footer class="bg-gray-50 border-t border-gray-200 mt-12 py-8">
        <div class="container mx-auto px-6 text-center">
            <p class="text-sm text-gray-400">
                &copy; {{ date('Y') }} Juguetería Windmill. Todos los derechos reservados.
            </p>
        </div>
    </footer>
</body>
</html>