<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoriaController extends Controller
{
    public function index()
    {
        // Traemos todas las categorías ordenadas alfabéticamente
        $categorias = Categoria::orderBy('nombre')->get();
        
        // Enviamos los datos al componente Vue 'Categorias/Index'
        return Inertia::render('Categorias/Index', [
            'categorias' => $categorias
        ]);
    }

    public function store(Request $request)
    {
        // Validamos que el nombre no esté vacío y no se repita
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias',
            'descripcion' => 'nullable|string'
        ]);

        Categoria::create($validated);

        // Recargamos la página para que Vue actualice la lista
        return redirect()->route('categorias.index');
    }
}