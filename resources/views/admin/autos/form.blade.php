@extends('layouts.app')
@section('titulo', 'Auto')
@section('contenido')
<h1 class="h3 mb-3">{{ $auto->exists ? 'Editar auto '.$auto->folio : 'Registrar auto' }}</h1>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data" style="max-width:700px"
      action="{{ $auto->exists ? route('admin.autos.update', $auto) : route('admin.autos.store') }}">
    @csrf
    @if ($auto->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Marca y modelo</label>
        <select name="modelo_id" class="form-select" required>
            <option value="">Selecciona...</option>
            @foreach ($modelos as $m)
                <option value="{{ $m->id }}" @selected(old('modelo_id', $auto->modelo_id) == $m->id)>{{ $m->marca->nombre }} {{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Año</label>
            <input type="number" name="anio" class="form-control" value="{{ old('anio', $auto->anio) }}" required></div>
        <div class="col-md-4 mb-3"><label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio', $auto->precio) }}" required></div>
        <div class="col-md-4 mb-3"><label class="form-label">Kilometraje (seminuevos)</label>
            <input type="number" name="kilometraje" class="form-control" value="{{ old('kilometraje', $auto->kilometraje) }}"></div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Color</label>
            <input type="text" name="color" class="form-control" value="{{ old('color', $auto->color) }}" required></div>
        <div class="col-md-4 mb-3"><label class="form-label">Transmisión</label>
            <select name="transmision" class="form-select">
                @foreach (['Manual', 'Automática'] as $o)
                    <option @selected(old('transmision', $auto->transmision) == $o)>{{ $o }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Combustible</label>
            <select name="combustible" class="form-select">
                @foreach (['Gasolina', 'Diésel', 'Híbrido', 'Eléctrico'] as $o)
                    <option @selected(old('combustible', $auto->combustible) == $o)>{{ $o }}</option>
                @endforeach
            </select></div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Tipo</label>
            <select name="tipo" class="form-select">
                @foreach (['Sedán', 'SUV', 'Pickup', 'Hatchback', 'Coupé'] as $o)
                    <option @selected(old('tipo', $auto->tipo) == $o)>{{ $o }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Condición</label>
            <select name="condicion" class="form-select">
                @foreach (['nuevo', 'seminuevo'] as $o)
                    <option value="{{ $o }}" @selected(old('condicion', $auto->condicion) == $o)>{{ ucfirst($o) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                @foreach (['disponible', 'apartado', 'vendido'] as $o)
                    <option value="{{ $o }}" @selected(old('estado', $auto->estado ?? 'disponible') == $o)>{{ ucfirst($o) }}</option>
                @endforeach
            </select></div>
    </div>

    <div class="mb-3"><label class="form-label">VIN (17 caracteres, único)</label>
        <input type="text" name="vin" maxlength="17" class="form-control" value="{{ old('vin', $auto->vin) }}" required></div>

    <div class="mb-3"><label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $auto->descripcion) }}</textarea></div>

    @if ($auto->exists)
        <p class="mb-1">Folio: <strong>{{ $auto->folio }}</strong></p>
        <div class="mb-3">
            @foreach ($auto->imagenes as $img)
                <label class="me-2">
                    <img src="{{ asset('storage/'.$img->ruta) }}" style="height:80px"><br>
                    <input type="checkbox" name="eliminar_imagenes[]" value="{{ $img->id }}"> Quitar
                </label>
            @endforeach
        </div>
    @endif

    <div class="mb-3"><label class="form-label">Fotografías (jpg o png, máx. 2 MB c/u)</label>
        <input type="file" name="imagenes[]" multiple accept="image/png,image/jpeg" class="form-control"></div>

    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('admin.autos.index') }}" class="btn btn-outline-secondary">Volver</a>
</form>
@endsection