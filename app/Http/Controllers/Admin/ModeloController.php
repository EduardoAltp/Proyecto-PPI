<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ModeloController extends Controller
{
    public function index()
    {
        return view('admin.modelos.index', [
            'modelos' => Modelo::with('marca')->orderBy('marca_id')->orderBy('nombre')->get(),
            'marcas' => Marca::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Modelo::create($request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'nombre' => 'required|string|max:100',
        ]));

        return back()->with('ok', 'Modelo creado.');
    }

    public function update(Request $request, Modelo $modelo)
    {
        $modelo->update($request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'nombre' => 'required|string|max:100',
        ]));

        return back()->with('ok', 'Modelo actualizado.');
    }

    public function destroy(Modelo $modelo)
    {
        try {
            $modelo->delete();
        } catch (QueryException $e) {
            return back()->withErrors('No se puede eliminar: tiene autos asociados.');
        }

        return back()->with('ok', 'Modelo eliminado.');
    }
}
