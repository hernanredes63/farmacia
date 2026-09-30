<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoriaController extends Controller
{
    public function index()
    {
    //traemos todas categorias ordenadas alfabeticamente
    $categorias = Categorias::orderBy('nombre')->get();

    //enviamos los datos al componente vue 'Categorias/Index'
    return Inertia::render('Categoria/INdex',[
    'categorias'=>$categorias
    ]);

}

    public function store(Request $request)
    {
        //validamos que el nombre no este vacio y no se repita
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|inique:categorias',
            'descripcion' => 'nullable|string' 
        ]);
        Categoria::create($validated);
        //recargamos la pagina para vue actualize la lista
        return redirect()->route('categotias.index');

    }
    
}
