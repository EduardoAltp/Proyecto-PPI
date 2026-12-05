<?php

namespace App\Http\Controllers;

use App\Models\Auto;
use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index(Request $r)
    {
        $autos = Auto::with('modelo.marca', 'imagenes')
            ->when($r->marca_id, fn ($q, $v) => $q->whereHas('modelo', fn ($m) => $m->where('marca_id', $v)))
            ->when($r->modelo_id, fn ($q, $v) => $q->where('modelo_id', $v))
            ->when($r->anio, fn ($q, $v) => $q->where('anio', $v))
            ->when($r->precio_min, fn ($q, $v) => $q->where('precio', '>=', $v))
            ->when($r->precio_max, fn ($q, $v) => $q->where('precio', '<=', $v))
            ->when($r->tipo, fn ($q, $v) => $q->where('tipo', $v))
            ->when($r->condicion, fn ($q, $v) => $q->where('condicion', $v))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalogo.index', [
            'autos' => $autos,
            'marcas' => Marca::orderBy('nombre')->get(),
            'modelos' => Modelo::with('marca')->orderBy('nombre')->get(),
            'tipos' => Auto::distinct()->orderBy('tipo')->pluck('tipo'),
        ]);
    }

    public function show(Auto $auto)
    {
        $auto->load('modelo.marca', 'imagenes');

        return view('catalogo.show', compact('auto'));
    }
}
