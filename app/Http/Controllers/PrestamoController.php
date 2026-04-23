<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index() {
        return response()->json(Prestamo::with(['libro', 'usuario'])->get());
    }

    public function store(Request $request) {
        $prestamo = Prestamo::create($request->all());
        return response()->json($prestamo, 201);
    }

    public function show($id) {
        $prestamo = Prestamo::find($id);
        return $prestamo ? response()->json($prestamo) : response()->json(['msj' => 'No encontrado'], 404);
    }

    public function update(Request $request, $id) {
        $prestamo = Prestamo::find($id);
        if ($prestamo) {
            $prestamo->update($request->all());
            return response()->json($prestamo);
        }
        return response()->json(['msj' => 'No encontrado'], 404);
    }

    public function destroy($id) {
        $prestamo = Prestamo::find($id);
        if ($prestamo) {
            $prestamo->delete();
            return response()->json(['msj' => 'Eliminado']);
        }
        return response()->json(['msj' => 'No encontrado'], 404);
    }
}