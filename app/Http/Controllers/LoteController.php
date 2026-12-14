<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lote;
use App\Models\Medicamentos;
use Inertia\Inertia;

class LoteController extends Controller
{
    public function index()
    {
        //TRaemos los lotes ordenados por fecha de vencimiento (los mas proximos a vencer primero)
        $lotes = Lote::with('medicamento')->orderBy('fecha_vencimiento', 'asc')->get();

        //Traemos el catalogo de medicamentos para el formulario

        $medicamentos = Medicamento::orderBy('nombre_comercial')->get();

        return Inertia::render('Lotes/Index', [
            'lotes' => $lotes,
            'medicamentos' => $medicamentos
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicamento_id' => 'required|exists:medicamentos,id' ,
            'codigo_lote'
        ])
    }
}
