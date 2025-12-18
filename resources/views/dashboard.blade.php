@extends('layouts.app')

@section('content')
<div class="container px-6 mx-auto grid">
    
    <h2 class="my-6 text-2xl font-semibold text-gray-700">
        Panel de Control 
    </h2>

    @if($productoEstrella)
    <div class="p-4 mb-8 bg-yellow-50 rounded-lg shadow-md border border-yellow-200">
        <div class="flex items-center">
            <div class="p-3 mr-4 text-yellow-600 bg-yellow-200 rounded-full">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600">
                    El Juguete Más Vendido
                </p>
                
                <h3 class="text-2xl font-bold text-gray-800 leading-tight">
                    {{ $nombreEstrella }}
                </h3>
                
                <p class="text-sm font-medium text-gray-600 mt-1">
                    ¡Se ha vendido <span class="text-yellow-700 font-bold">{{ $ventasEstrella }}</span> veces!
                </p>
            </div>
        </div>
    </div>
    @endif

    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs border border-gray-200">
            <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 001-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Total Juguetes</p>
                <p class="text-lg font-semibold text-gray-700">{{ $totalJuguetes }}</p>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs border border-gray-200">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Valor Inventario</p>
                <p class="text-lg font-semibold text-gray-700">${{ number_format($valorInventario, 2) }}</p>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs border border-gray-200">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Ventas Totales</p>
                <p class="text-lg font-semibold text-gray-700">
                    {{ $totalVentas }} <span class="text-xs text-gray-500">unidades</span>
                </p>
            </div>
        </div>
        
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs border border-gray-200">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Clientes</p>
                <p class="text-lg font-semibold text-gray-700">{{ $totalClientes }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs border border-gray-200">
            <h4 class="mb-4 font-semibold text-gray-800">
                Top 5 Juguetes Más Vendidos
            </h4>
            <canvas id="bars"></canvas>
        </div>
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs border border-gray-200">
            <h4 class="mb-4 font-semibold text-gray-800">
                Ventas por Categoría
            </h4>
            <div class="relative h-64">
                <canvas id="pieCategories"></canvas>
            </div>
        </div>
    </div>

    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs border border-gray-200">
        <div class="w-full overflow-x-auto">
            <h4 class="p-4 font-semibold text-gray-800 bg-white border-b">
                Recién Agregados
            </h4>
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">Juguete</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Stock</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                     @foreach($ultimosJuguetes as $juguete)
                        <tr class="text-gray-700">
                            <td class="px-4 py-3 text-sm font-semibold">{{ $juguete->nombre }}</td>
                            <td class="px-4 py-3 text-sm text-green-600">${{ $juguete->precio }}</td>
                            <td class="px-4 py-3 text-xs">{{ $juguete->stock }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end mb-8">
         <a href="{{ route('dashboard.excel') }}" 
           class="flex items-center justify-between px-4 py-2 text-sm font-semibold text-white rounded-lg shadow-md focus:outline-none bg-green-600 hover:bg-green-700">
            <span class="mr-2">Descargar Reporte Excel</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Barras
    const ctx = document.getElementById('bars').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($nombresGrafico) !!}, 
            datasets: [{
                label: 'Unidades Vendidas',
                data: {!! json_encode($datosGrafico) !!},
                backgroundColor: 'rgba(124, 58, 237, 0.5)',
                borderColor: 'rgba(124, 58, 237, 1)',
                borderWidth: 2,
                borderRadius: 5,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, grid: {display: false} }, x: { grid: {display: false} } },
            plugins: { legend: { display: false } }
        }
    });

    // Pastel
    const ctxPie = document.getElementById('pieCategories').getContext('2d');
    const myPieChart = new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($catNombres) !!},
            datasets: [{
                data: {!! json_encode($catVentas) !!},
                backgroundColor: ['#7e3af2', '#1c64f2', '#0694a2', '#ff5a1f', '#e02424', '#3f83f8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection