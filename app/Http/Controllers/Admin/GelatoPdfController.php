<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gelato;
use Barryvdh\DomPDF\Facade\Pdf;

class GelatoPdfController extends Controller
{
    public function export()
    {
        $gelatos = Gelato::orderBy('kategori')
            ->orderBy('nama_gelato')
            ->get();

        $pdf = Pdf::loadView('admin.gelatos.pdf', compact('gelatos'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Daftar-Gelato-FROSTE.pdf');
    }
}
