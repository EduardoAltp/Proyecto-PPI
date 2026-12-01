@extends('layouts.app')
@section('titulo', 'Citas')
@section('contenido')
<h1 class="h3 mb-3">Todas las citas</h1>

<table class="table table-striped bg-white">
    <tr><th>Folio</th><th>Cliente</th><th>Contacto</th><th>Auto</th><th>Fecha</th><th>Estatus</th></tr>
    @foreach ($citas as $cita)
        <tr>
            <td>{{ $cita->folio }}</td>
            <td>{{ $cita->user->name }}</td>
            <td>{{ $cita->nombre_contacto }}<br><small>{{ $cita->telefono_contacto }} · {{ $cita->email_contacto }}</small></td>
            <td>{{ $cita->auto->modelo->marca->nombre }} {{ $cita->auto->modelo->nombre }}</td>
            <td>{{ $cita->fecha->format('d/m/Y H:i') }}</td>
            <td>
                <form method="POST" action="{{ route('admin.citas.update', $cita) }}" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="estatus" class="form-select form-select-sm">
                        @foreach (['pendiente', 'confirmada', 'cancelada', 'realizada'] as $e)
                            <option value="{{ $e }}" @selected($cita->estatus == $e)>{{ ucfirst($e) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary">Guardar</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
{{ $citas->links() }}
@endsection