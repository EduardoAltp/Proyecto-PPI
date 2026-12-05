<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MarcaController extends Controller
{
    public function index()
    {
        return view('admin.marcas.index', ['marcas' => Marca::orderBy('nombre')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:100|unique:marcas,nombre']);
        Marca::create($data);

        return back()->with('ok', 'Marca creada.');
    }

    public function update(Request $request, Marca $marca)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('marcas', 'nombre')->ignore($marca->id)],
        ]);
        $marca->update($data);

        return back()->with('ok', 'Marca actualizada.');
    }

    public function destroy(Marca $marca)
    {
        try {
            $marca->delete();
        } catch (QueryException $e) {
            return back()->withErrors('No se puede eliminar: tiene autos asociados.');
        }

        return back()->with('ok', 'Marca eliminada.');
    }
}
