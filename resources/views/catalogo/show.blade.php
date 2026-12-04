@extends('layouts.app')
@section('titulo', 'Detalle del auto')
@section('contenido')
<h1 class="h3">{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }} {{ $auto->anio }}</h1>

<div class="row mt-3">
    <div class="col-md-6">
    @php $fotos = $auto->imagenes; @endphp
    @if ($fotos->count() > 1)
        <div id="galeria" class="carousel slide mb-3" data-bs-ride="false">
            <div class="carousel-inner rounded shadow-sm">
                @foreach ($fotos as $i => $img)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/'.$img->ruta) }}" class="d-block w-100" style="max-height:420px;object-fit:cover" alt="Foto {{ $i + 1 }}">
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#galeria" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
            <button class="carousel-control-next" type="button" data-bs-target="#galeria" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
    @elseif ($fotos->count() === 1)
        <img src="{{ asset('storage/'.$fotos->first()->ruta) }}" class="img-fluid rounded shadow-sm mb-3" alt="Foto del auto">
    @else
        <div class="bg-secondary-subtle text-muted rounded d-flex align-items-center justify-content-center" style="height:300px">Sin fotografías</div>
    @endif
</div>
    <div class="col-md-6">
        <table class="table">
            <tr><th>Precio</th><td>${{ number_format($auto->precio, 2) }}</td></tr>
            <tr><th>Condición</th><td>{{ ucfirst($auto->condicion) }}</td></tr>
            @if ($auto->kilometraje !== null)
                <tr><th>Kilometraje</th><td>{{ number_format($auto->kilometraje) }} km</td></tr>
            @endif
            <tr><th>Color</th><td>{{ $auto->color }}</td></tr>
            <tr><th>Tipo</th><td>{{ $auto->tipo }}</td></tr>
            <tr><th>Transmisión</th><td>{{ $auto->transmision }}</td></tr>
            <tr><th>Combustible</th><td>{{ $auto->combustible }}</td></tr>
            <tr><th>Estado</th><td>{{ ucfirst($auto->estado) }}</td></tr>
            <tr><th>VIN</th><td>{{ $auto->vin }}</td></tr>
            <tr><th>Folio</th><td>{{ $auto->folio }}</td></tr>
        </table>
        <p>{{ $auto->descripcion }}</p>

        @auth
            <form method="POST" action="{{ route('favoritos.toggle', $auto) }}" class="d-inline">
                @csrf
                <button class="btn btn-outline-danger">
                    {{ auth()->user()->favoritos->contains($auto->id) ? 'Quitar de favoritos' : 'Agregar a favoritos' }}
                </button>
            </form>
            @if ($auto->estado !== 'vendido')
                <a href="{{ route('citas.create', ['auto' => $auto->id]) }}" class="btn btn-primary">Agendar cita</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">Inicia sesión para agendar o guardar favoritos</a>
        @endauth
    </div>
</div>
@endsection