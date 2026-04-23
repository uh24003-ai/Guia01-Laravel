<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index() {
        return response()->json(Categoria::all());
    }

    public function store(Request $request) {
        $categoria = Categoria::create($request->all());
        return response()->json($categoria, 201);
    }

    public function show($id) {
        $categoria = Categoria::find($id);
        return $categoria ? response()->json($categoria) : response()->json(['msj' => 'No encontrado'], 404);
    }

    public function update(Request $request, $id) {
        $categoria = Categoria::find($id);
        if ($categoria) {
            $categoria->update($request->all());
            return response()->json($categoria);
        }
        return response()->json(['msj' => 'No encontrado'], 404);
    }

    public function destroy($id) {
        $categoria = Categoria::find($id);
        if ($categoria) {
            $categoria->delete();
            return response()->json(['msj' => 'Eliminado']);
        }
        return response()->json(['msj' => 'No encontrado'], 404);
    }
}