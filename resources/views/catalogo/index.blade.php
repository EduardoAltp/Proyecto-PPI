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
        @php $foto = $auto->imagenes->first(); @endphp
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="position-relative">
                    @if ($foto)
                        <img src="{{ asset('storage/'.$foto->ruta) }}" class="card-img-top"
                             style="height:200px;object-fit:cover"
                             alt="{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }}">
                    @else
                        <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                             style="height:200px">Sin foto</div>
                    @endif
                    <span class="badge position-absolute top-0 start-0 m-2 {{ $auto->condicion === 'nuevo' ? 'text-bg-success' : 'text-bg-info' }}">
                        {{ ucfirst($auto->condicion) }}
                    </span>
                    @if ($auto->estado !== 'disponible')
                        <span class="badge position-absolute top-0 end-0 m-2 {{ $auto->estado === 'vendido' ? 'text-bg-danger' : 'text-bg-warning' }}">
                            {{ ucfirst($auto->estado) }}
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }}</h5>
                    <p class="text-muted small mb-2">{{ $auto->anio }} · {{ $auto->tipo }} · {{ $auto->transmision }}</p>
                    <p class="h5 text-primary mb-0">${{ number_format($auto->precio, 2) }}</p>
                    @if ($auto->kilometraje !== null)
                        <small class="text-muted">{{ number_format($auto->kilometraje) }} km</small>
                    @endif
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('catalogo.show', $auto) }}" class="btn btn-sm btn-primary w-100">Ver detalle</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">No hay autos con esos filtros.</div></div>
    @endforelse
</div>

{{ $autos->links() }}
@endsection