@extends('layouts.app')
@section('titulo', 'Catálogo')
@section('contenido')
<h1 class="h3 mb-3">Catálogo de autos</h1>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-2">
        <select name="marca_id" class="form-select">
            <option value="">Marca</option>
            @foreach ($marcas as $m)
                <option value="{{ $m->id }}" @selected(request('marca_id') == $m->id)>{{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="modelo_id" class="form-select">
            <option value="">Modelo</option>
            @foreach ($modelos as $m)
                <option value="{{ $m->id }}" @selected(request('modelo_id') == $m->id)>{{ $m->marca->nombre }} {{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-1"><input type="number" name="anio" class="form-control" placeholder="Año" value="{{ request('anio') }}"></div>
    <div class="col-md-2"><input type="number" name="precio_min" class="form-control" placeholder="Precio mín." value="{{ request('precio_min') }}"></div>
    <div class="col-md-2"><input type="number" name="precio_max" class="form-control" placeholder="Precio máx." value="{{ request('precio_max') }}"></div>
    <div class="col-md-1">
        <select name="tipo" class="form-select">
            <option value="">Tipo</option>
            @foreach ($tipos as $t)
                <option @selected(request('tipo') == $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-1">
        <select name="condicion" class="form-select">
            <option value="">Estado</option>
            <option value="nuevo" @selected(request('condicion') == 'nuevo')>Nuevo</option>
            <option value="seminuevo" @selected(request('condicion') == 'seminuevo')>Seminuevo</option>
        </select>
    </div>
    <div class="col-md-1 d-grid"><button class="btn btn-primary">Buscar</button></div>
</form>

<div class="row">
    @forelse ($autos as $auto)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if ($auto->imagenes->first())
                    <img src="{{ asset('storage/'.$auto->imagenes->first()->ruta) }}" class="card-img-top" style="height:200px;object-fit:cover">
                @endif
                <div class="card-body">
                    <h5>{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }} {{ $auto->anio }}</h5>
                    <p class="mb-1">${{ number_format($auto->precio, 2) }} · {{ ucfirst($auto->condicion) }} · {{ $auto->tipo }}</p>
                    <span class="badge bg-secondary">{{ ucfirst($auto->estado) }}</span>
                </div>
                <div class="card-footer">
                    <a href="{{ route('catalogo.show', $auto) }}" class="btn btn-sm btn-primary">Ver detalle</a>
                </div>
            </div>
        </div>
    @empty
        <p>No hay autos con esos filtros.</p>
    @endforelse
</div>

{{ $autos->links() }}
@endsection