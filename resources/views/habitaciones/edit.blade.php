@extends('adminlte::page')

@section('content_header')
    <h1>Editar Habitación</h1>
    <hr>
@stop

@section('content')

<div class="card card-warning shadow-none">
    <div class="card-header">
        <h3 class="card-title">Modificar datos</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('habitaciones.update',$habitacion->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-4">
                @if($habitacion->foto)
                    <img src="{{ asset($habitacion->foto) }}" width="150" class="mb-2">
                @endif
                <input type="file" name="foto" class="form-control">
            </div>

            <div class="col-md-8">

                <div class="row">

                    <div class="col-md-4">
                        <label>Número</label>
                        <input type="text" name="numero" value="{{ $habitacion->numero }}" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Piso</label>
                        <input type="number" name="piso" value="{{ $habitacion->piso }}" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control">
                            <option {{ $habitacion->tipo=='simple'?'selected':'' }}>simple</option>
                            <option {{ $habitacion->tipo=='doble'?'selected':'' }}>doble</option>
                            <option {{ $habitacion->tipo=='suite'?'selected':'' }}>suite</option>
                        </select>
                    </div>

                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <label>Precio</label>
                        <input type="number" name="precio" value="{{ $habitacion->precio }}" class="form-control">
                    </div>
                </div>

            </div>

        </div>

        <hr>

        <a href="{{ route('habitaciones.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-warning">Actualizar</button>

        </form>
    </div>
</div>

@stop