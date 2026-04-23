<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        // El "with" sirve para que en la lista aparezca el nombre del autor de una vez
        $libros = Libro::with(['autor'])->get();
        return response()->json($libros);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'anio_publicacion' => 'required|integer',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $libro = Libro::create($request->all());

        return response()->json(['mensaje' => 'Libro guardado con éxito', 'libro' => $libro], 201);
    }
}