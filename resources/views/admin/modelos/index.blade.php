@extends('layouts.app')
@section('titulo', 'Modelos')
@section('contenido')
<h1 class="h3 mb-3">Modelos</h1>

<form method="POST" action="{{ route('admin.modelos.store') }}" class="d-flex gap-2 mb-4" style="max-width:600px">
    @csrf
    <select name="marca_id" class="form-select" required>
        <option value="">Marca</option>
        @foreach ($marcas as $m)
            <option value="{{ $m->id }}">{{ $m->nombre }}</option>
        @endforeach
    </select>
    <input type="text" name="nombre" class="form-control" placeholder="Nuevo modelo" required>
    <button class="btn btn-primary">Agregar</button>
</form>

<table class="table bg-white">
    @foreach ($modelos as $modelo)
        <tr>
            <td>
                <form method="POST" action="{{ route('admin.modelos.update', $modelo) }}" class="d-flex gap-2">
                    @csrf @method('PUT')
                    <select name="marca_id" class="form-select">
                        @foreach ($marcas as $m)
                            <option value="{{ $m->id }}" @selected($modelo->marca_id == $m->id)>{{ $m->nombre }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="nombre" value="{{ $modelo->nombre }}" class="form-control">
                    <button class="btn btn-warning btn-sm">Guardar</button>
                </form>
            </td>
            <td>
                <form method="POST" action="{{ route('admin.modelos.destroy', $modelo) }}" onsubmit="return confirm('¿Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection