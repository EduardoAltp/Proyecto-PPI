@extends('layouts.app')
@section('titulo', 'Detalle del auto')
@section('contenido')
<h1 class="h3">{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }} {{ $auto->anio }}</h1>

<div class="row mt-3">
    <div class="col-md-6">
        @forelse ($auto->imagenes as $img)
            <img src="{{ asset('storage/'.$img->ruta) }}" class="img-fluid rounded mb-2">
        @empty
            <p class="text-muted">Sin fotografías.</p>
        @endforelse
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