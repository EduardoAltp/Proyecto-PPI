@extends('layouts.app')
@section('titulo', 'Marcas')
@section('contenido')
<h1 class="h3 mb-3">Marcas</h1>

<form method="POST" action="{{ route('admin.marcas.store') }}" class="d-flex gap-2 mb-4" style="max-width:500px">
    @csrf
    <input type="text" name="nombre" class="form-control" placeholder="Nueva marca" required>
    <button class="btn btn-primary">Agregar</button>
</form>

<table class="table bg-white">
    @foreach ($marcas as $marca)
        <tr>
            <td>
                <form method="POST" action="{{ route('admin.marcas.update', $marca) }}" class="d-flex gap-2">
                    @csrf @method('PUT')
                    <input type="text" name="nombre" value="{{ $marca->nombre }}" class="form-control">
                    <button class="btn btn-warning btn-sm">Guardar</button>
                </form>
            </td>
            <td>
                <form method="POST" action="{{ route('admin.marcas.destroy', $marca) }}" onsubmit="return confirm('¿Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection