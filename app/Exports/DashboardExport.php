<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected $datos;

    public function __construct($datos)
    {
        $this->datos = $datos;
    }

    public function array(): array
    {
        $reporte = [
            ['REPORTE EJECUTIVO DE JUGUETERÍA'], 
            ['Fecha de generación', date('d/m/Y')],
            [''], 
            ['MÉTRICAS GENERALES'], 
            ['Total de Juguetes', $this->datos['totalJuguetes']],
            ['Valor del Inventario', '$' . number_format($this->datos['valorInventario'], 2)],
            ['Ventas Totales (Unidades)', $this->datos['totalVentas']],
            ['Clientes Registrados', $this->datos['totalClientes']],
            [''], 
            ['PRODUCTO ESTRELLA'], 
            ['Nombre', $this->datos['productoEstrella'] ? $this->datos['productoEstrella']->nombre : 'N/A'],
            ['Total Vendidos', $this->datos['productoEstrella'] ? $this->datos['productoEstrella']->ventas : 0],
            [''],
            ['TOP 5 JUGUETES MÁS VENDIDOS'],
            ['Nombre del Juguete', 'Unidades Vendidas']
        ];

        //Top 5
        foreach($this->datos['top5'] as $juguete) {
            $reporte[] = [$juguete->nombre, $juguete->ventas];
        }

        return $reporte;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true, 'color' => ['rgb' => '4c1d95']]],
            10 => ['font' => ['bold' => true, 'color' => ['rgb' => '4c1d95']]],
            14 => ['font' => ['bold' => true, 'color' => ['rgb' => '4c1d95']]],
        ];
    }
}