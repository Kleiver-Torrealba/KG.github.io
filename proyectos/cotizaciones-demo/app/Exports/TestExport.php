<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TestExport implements FromCollection, WithHeadings
{
    /**
     * Devuelve la data que irá al Excel
     */
    public function collection()
    {
        // Seleccionamos campos de la tabla users
        return User::select('id', 'name', 'email', 'created_at')->get();
    }

    /**
     * Encabezados de las columnas
     */
    public function headings(): array
    {
        return ["ID", "Nombre", "Email", "Fecha de creación"];
    }
}
