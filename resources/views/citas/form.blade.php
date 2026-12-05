@extends('layouts.app')
@section('titulo', 'Cita')
@section('contenido')
<h1 class="h3 mb-3">{{ $cita->exists ? 'Reprogramar cita '.$cita->folio : 'Agendar cita o prueba de manejo' }}</h1>

<form method="POST" action="{{ $cita->exists ? route('citas.update', $cita) : route('citas.store') }}" style="max-width:600px">
    @csrf
    @if ($cita->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Auto de interés</label>
        <select name="auto_id" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach ($autos as $a)
                <option value="{{ $a->id }}" @selected(old('auto_id', $cita->auto_id) == $a->id)>
                    {{ $a->modelo->marca->nombre }} {{ $a->modelo->nombre }} {{ $a->anio }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha y hora</label>
        <input type="datetime-local" name="fecha" class="form-control" required
               value="{{ old('fecha', $cita->fecha?->format('Y-m-d\TH:i')) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre de contacto</label>
        <input type="text" name="nombre_contacto" class="form-control" required
               value="{{ old('nombre_contacto', $cita->nombre_contacto ?? auth()->user()->name) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono_contacto" class="form-control" required
               value="{{ old('telefono_contacto', $cita->telefono_contacto) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" name="email_contacto" class="form-control" required
               value="{{ old('email_contacto', $cita->email_contacto ?? auth()->user()->email) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Comentarios</label>
        <textarea name="comentarios" class="form-control" rows="3">{{ old('comentarios', $cita->comentarios) }}</textarea>
    </div>
    <button class="btn btn-primary">{{ $cita->exists ? 'Guardar cambios' : 'Agendar' }}</button>
    <a href="{{ route('citas.index') }}" class="btn btn-outline-secondary">Volver</a>
</form>
@endsection