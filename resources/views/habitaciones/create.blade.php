@extends('adminlte::page')

@section('content_header')
    <h1>Registrar Habitación</h1>
    <hr>
@stop

@section('content')

<div class="card card-primary shadow-none">
    <div class="card-header">
        <h3 class="card-title">Ingrese los datos</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('habitaciones.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-4">
                <label>Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <div class="col-md-8">
                <div class="row">

                    <div class="col-md-4">
                        <label>Número</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="fas fa-bed"></i></span>
                            <input type="text" name="numero" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label>Piso</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                            <input type="number" name="piso" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control" required>
                            <option value="simple">Simple</option>
                            <option value="doble">Doble</option>
                            <option value="suite">Suite</option>
                        </select>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-4">
                        <label>Precio</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                            <input type="number" name="precio" class="form-control" required>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <hr>

        <a href="{{ route('habitaciones.index') }}" class="btn btn-secondary">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>

        </form>
    </div>
</div>

@stop