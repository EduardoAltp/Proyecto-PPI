@extends('layouts.app')
@section('titulo', 'Autos')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Inventario de autos</h1>
    <a href="{{ route('admin.autos.create') }}" class="btn btn-primary">Nuevo auto</a>
</div>

<table class="table table-striped bg-white">
    <tr><th>Folio</th><th>Auto</th><th>Año</th><th>Precio</th><th>Estado</th><th>VIN</th><th>Acciones</th></tr>
    @foreach ($autos as $auto)
        <tr>
            <td>{{ $auto->folio }}</td>
            <td>{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }}</td>
            <td>{{ $auto->anio }}</td>
            <td>${{ number_format($auto->precio, 2) }}</td>
            <td>{{ ucfirst($auto->estado) }}</td>
            <td>{{ $auto->vin }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('admin.autos.edit', $auto) }}" class="btn btn-warning btn-sm">Editar</a>
                <form method="POST" action="{{ route('admin.autos.destroy', $auto) }}" onsubmit="return confirm('¿Eliminar este auto?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
{{ $autos->links() }}
@endsection