@extends('layouts.app')
@section('titulo', 'Mis citas')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Mis citas</h1>
    <a href="{{ route('citas.create') }}" class="btn btn-primary">Nueva cita</a>
</div>

<table class="table table-striped bg-white">
    <tr><th>Folio</th><th>Auto</th><th>Fecha y hora</th><th>Estatus</th><th>Acciones</th></tr>
    @forelse ($citas as $cita)
        <tr>
            <td>{{ $cita->folio }}</td>
            <td>{{ $cita->auto->modelo->marca->nombre }} {{ $cita->auto->modelo->nombre }}</td>
            <td>{{ $cita->fecha->format('d/m/Y H:i') }}</td>
            <td>{{ ucfirst($cita->estatus) }}</td>
            <td class="d-flex gap-2">
                @if (in_array($cita->estatus, ['pendiente', 'confirmada']))
                    <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning btn-sm">Reprogramar</a>
                    <form method="POST" action="{{ route('citas.destroy', $cita) }}" onsubmit="return confirm('¿Cancelar la cita?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Cancelar</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No tienes citas.</td></tr>
    @endforelse
</table>
@endsection