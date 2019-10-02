@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Bodegas</div>
                    <div class="head-list">
                        <a href="{{ url('/mantenedores/bodegas_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
                    </div>
                    <div class="card-body">

                        @foreach($consulta as $bodega)
                            {{$bodega->id}} --- {{$bodega->nombre}} --- {{$bodega->direccion}} <a href="{{ url('/mantenedores/bodegas_editar/'.$bodega->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                            <a href="{{ url('/mantenedores/bodegas_eliminar/'.$bodega->id) }}" ><i class="text danger fa fa-trash" title="Eliminar Registro "></i></a>
                            <br>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
