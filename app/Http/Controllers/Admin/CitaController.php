<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with('user', 'auto.modelo.marca')->orderByDesc('fecha')->paginate(15);

        return view('admin.citas.index', compact('citas'));
    }

    public function update(Request $request, Cita $cita)
    {
        $cita->update($request->validate([
            'estatus' => 'required|in:pendiente,confirmada,cancelada,realizada',
        ]));

        return back()->with('ok', 'Estatus actualizado.');
    }
}
