<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index() {
        return response()->json(Autor::all());
    }

    public function store(Request $request) {
        $autor = Autor::create($request->all());
        return response()->json($autor, 201);
    }

    public function show($id) {
        $autor = Autor::find($id);
        return $autor ? response()->json($autor) : response()->json(['msj' => 'No encontrado'], 404);
    }

    public function update(Request $request, $id) {
        $autor = Autor::find($id);
        if ($autor) {
            $autor->update($request->all());
            return response()->json($autor);
        }
        return response()->json(['msj' => 'No encontrado'], 404);
    }

    public function destroy($id) {
        $autor = Autor::find($id);
        if ($autor) {
            $autor->delete();
            return response()->json(['msj' => 'Eliminado']);
        }
        return response()->json(['msj' => 'No encontrado'], 404);
    }
}