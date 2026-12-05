<?php

namespace App\Http\Controllers;

use App\Mail\CitaAgendada;
use App\Models\Auto;
use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CitaController extends Controller
{
    public function index()
    {
        $citas = auth()->user()->citas()->with('auto.modelo.marca')->orderBy('fecha')->get();

        return view('citas.index', compact('citas'));
    }

    public function create(Request $request)
    {
        return view('citas.form', [
            'cita' => new Cita(['auto_id' => $request->auto]),
            'autos' => $this->autosDisponibles(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $this->validarRestricciones($data);

        $data['folio'] = 'CIT-'.strtoupper(Str::random(8));
        $data['user_id'] = auth()->id();

        $cita = Cita::create($data);

        try {
            Mail::to($cita->email_contacto)->send(
                new CitaAgendada($cita->load('auto.modelo.marca'))
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('citas.index')->with('ok', 'Cita agendada.');
    }

    public function edit(Cita $cita)
    {
        $this->autorizar($cita);

        return view('citas.form', ['cita' => $cita, 'autos' => $this->autosDisponibles()]);
    }

    public function update(Request $request, Cita $cita)
    {
        $this->autorizar($cita);
        $data = $this->validar($request);
        $this->validarRestricciones($data, $cita);

        $cita->update($data);

        return redirect()->route('citas.index')->with('ok', 'Cita reprogramada.');
    }

    // Cancelar: la cita no se borra, cambia de estatus
    public function destroy(Cita $cita)
    {
        $this->autorizar($cita);
        $cita->update(['estatus' => 'cancelada']);

        return redirect()->route('citas.index')->with('ok', 'Cita cancelada.');
    }

    private function autorizar(Cita $cita): void
    {
        abort_if($cita->user_id !== auth()->id(), 403);
    }

    private function autosDisponibles()
    {
        return Auto::with('modelo.marca')->where('estado', '!=', 'vendido')->get();
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'auto_id' => 'required|exists:autos,id',
            'fecha' => 'required|date|after:now',
            'nombre_contacto' => 'required|string|max:100',
            'telefono_contacto' => 'required|string|max:20',
            'email_contacto' => 'required|email',
            'comentarios' => 'nullable|string',
        ]);
    }

    private function validarRestricciones(array $data, ?Cita $cita = null): void
    {
        $fecha = Carbon::parse($data['fecha']);
        $errores = [];

        if (Auto::findOrFail($data['auto_id'])->estado === 'vendido') {
            $errores['auto_id'] = 'No se puede agendar sobre un auto vendido.';
        }

        $activas = Cita::where('estatus', '!=', 'cancelada')
            ->when($cita, fn ($q) => $q->where('id', '!=', $cita->id));

        if ((clone $activas)->where('user_id', auth()->id())->whereDate('fecha', $fecha->toDateString())->exists()) {
            $errores['fecha'] = 'Solo puedes agendar una cita por día.';
        } elseif ((clone $activas)->where('fecha', $fecha)->exists()) {
            $errores['fecha'] = 'Esa fecha y hora ya están ocupadas.';
        }

        if ($errores) {
            throw ValidationException::withMessages($errores);
        }
    }
}
