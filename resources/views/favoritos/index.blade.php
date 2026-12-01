@extends('layouts.app')
@section('titulo', 'Favoritos')
@section('contenido')
<h1 class="h3 mb-3">Mis favoritos</h1>
<div class="row">
    @forelse ($autos as $auto)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if ($auto->imagenes->first())
                    <img src="{{ asset('storage/'.$auto->imagenes->first()->ruta) }}" class="card-img-top" style="height:200px;object-fit:cover">
                @endif
                <div class="card-body">
                    <h5>{{ $auto->modelo->marca->nombre }} {{ $auto->modelo->nombre }} {{ $auto->anio }}</h5>
                    <p>${{ number_format($auto->precio, 2) }}</p>
                </div>
                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('catalogo.show', $auto) }}" class="btn btn-sm btn-primary">Ver</a>
                    <form method="POST" action="{{ route('favoritos.toggle', $auto) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Quitar</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p>Aún no tienes favoritos.</p>
    @endforelse
</div>
@endsection