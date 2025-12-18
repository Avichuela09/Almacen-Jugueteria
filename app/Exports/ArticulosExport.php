<?php

namespace App\Exports;

use App\Models\Articulo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ArticulosExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Articulo::all();
    }

    
    public function headings(): array
    {
        return [
            'ID',
            'Nombre del Juguete',
            'Descripción',
            'Precio',
            'Stock',
            'Categoría',
        ];
    }

    public function map($articulo): array
    {
        return [
            $articulo->id,
            $articulo->nombre,
            $articulo->descripcion,
            $articulo->precio,
            $articulo->stock,
            $articulo->categoria ? $articulo->categoria->nombre : 'Sin Categoría',
        ];
    }
}