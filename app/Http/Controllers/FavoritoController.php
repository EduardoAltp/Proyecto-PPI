<?php

namespace App\Http\Controllers;

use App\Models\Auto;

class FavoritoController extends Controller
{
    public function index()
    {
        $autos = auth()->user()->favoritos()->with('modelo.marca', 'imagenes')->get();

        return view('favoritos.index', compact('autos'));
    }

    public function toggle(Auto $auto)
    {
        auth()->user()->favoritos()->toggle($auto->id);

        return back();
    }
}
