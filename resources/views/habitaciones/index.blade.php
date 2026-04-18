@extends('adminlte::page')

@section('content_header')
    <h1>Habitaciones</h1>
    <hr>
@stop

@section('content')

@if(session('mensaje'))
<div class="alert alert-success">
    {{ session('mensaje') }}
</div>
@endif

<div class="card card-primary shadow-none">
    <div class="card-header">
        <h3 class="card-title">Listado de Habitaciones</h3>
        <div class="card-tools">
            <a href="{{ route('habitaciones.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-plus"></i> Nueva Habitación
            </a>
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Piso</th>
                <th>Tipo</th>
                <th>Precio</th>
                <th>Foto</th>
                <th>Acciones</th>
            </tr>

            @foreach($habitaciones as $h)
            <tr>
                <td>{{ $h->id }}</td>
                <td>{{ $h->numero }}</td>
                <td>{{ $h->piso }}</td>
                <td>{{ $h->tipo }}</td>
                <td>{{ $h->precio }}</td>
                <td>
                    @if($h->foto)
                        <img src="{{ asset($h->foto) }}" width="80">
                    @endif
                </td>
                <td>
                    <a href="{{ route('habitaciones.edit',$h->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form action="{{ route('habitaciones.destroy',$h->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>

@stop