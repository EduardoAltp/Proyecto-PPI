<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auto;
use App\Models\Modelo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AutoController extends Controller
{
    public function index()
    {
        $autos = Auto::with('modelo.marca', 'imagenes')->latest()->paginate(10);

        return view('admin.autos.index', compact('autos'));
    }

    public function create()
    {
        return view('admin.autos.form', ['auto' => new Auto, 'modelos' => Modelo::with('marca')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->reglas());
        $data['folio'] = 'AUT-'.strtoupper(Str::random(8));

        $auto = Auto::create(collect($data)->except('imagenes')->all());
        $this->guardarImagenes($request, $auto);

        return redirect()->route('admin.autos.index')->with('ok', 'Auto registrado.');
    }

    public function edit(Auto $auto)
    {
        $auto->load('imagenes');

        return view('admin.autos.form', ['auto' => $auto, 'modelos' => Modelo::with('marca')->get()]);
    }

    public function update(Request $request, Auto $auto)
    {
        $data = $request->validate($this->reglas($auto));
        $auto->update(collect($data)->except('imagenes')->all());

        if ($request->filled('eliminar_imagenes')) {
            foreach ($auto->imagenes()->whereIn('id', $request->eliminar_imagenes)->get() as $img) {
                Storage::disk('public')->delete($img->ruta);
                $img->delete();
            }
        }
        $this->guardarImagenes($request, $auto);

        return redirect()->route('admin.autos.index')->with('ok', 'Auto actualizado.');
    }

    public function destroy(Auto $auto)
    {
        $auto->delete(); // soft delete

        return redirect()->route('admin.autos.index')->with('ok', 'Auto eliminado.');
    }

    private function reglas(?Auto $auto = null): array
    {
        return [
            'modelo_id' => 'required|exists:modelos,id',
            'anio' => 'required|integer|min:1990|max:'.(date('Y') + 1),
            'precio' => 'required|numeric|min:0',
            'kilometraje' => 'nullable|required_if:condicion,seminuevo|integer|min:0',
            'color' => 'required|string|max:50',
            'transmision' => 'required|in:Manual,Automática',
            'combustible' => 'required|in:Gasolina,Diésel,Híbrido,Eléctrico',
            'tipo' => 'required|string|max:50',
            'condicion' => 'required|in:nuevo,seminuevo',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:disponible,apartado,vendido',
            'vin' => ['required', 'string', 'size:17', Rule::unique('autos', 'vin')->ignore($auto?->id)],
            'imagenes.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    private function guardarImagenes(Request $request, Auto $auto): void
    {
        foreach ($request->file('imagenes', []) as $archivo) {
            $auto->imagenes()->create([
                'ruta' => $archivo->store('autos', 'public'),
                'nombre_original' => $archivo->getClientOriginalName(),
            ]);
        }
    }
}
