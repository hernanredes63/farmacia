<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MedicamentoController extends Controller
{
    public function index()
    {
        //Traemos los medicamentos con su categoria (Eager Loading)
        $medicamentos = Medicamento::with('categoria')->orderBy('nombre_comercial')->get();

        //Traemos las categorias para el <select> del formulario
        $categorias = Categoria::orderBy('nombre')->get();

        return Inertia::render('Medicamentos/Index',[
            'medicamentos' => $medicamentos,
            'categoria' => $categorias
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre_comercial'=>'required|string|max:255',
            'nombre_generico'=>'required|string|max:255',
            'presentacion'=>'required|string|max:255',
            'requiere_receta'=>'boolean'
        ]);
        Medicamento::create($validated);
        return redirect()->route('medicamentos.index');
    }
}
