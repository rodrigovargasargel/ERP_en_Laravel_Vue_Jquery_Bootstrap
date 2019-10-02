@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Proveedores</div>
                    <div class="head-list">
                        <a href="{{ url('/mantenedores/proveedores_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
                    </div>
                    <div class="card-body">

                        @foreach($consulta as $proveedor)
                            {{$proveedor->id}} --- {{$proveedor->nombre}} --- {{$proveedor->direccion}} <a href="{{ url('/mantenedores/proveedores_editar/'.$proveedor->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                            <a href="{{ url('/mantenedores/proveedores_eliminar/'.$proveedor->id) }}" ><i class="text danger fa fa-trash" title="Eliminar Registro "></i></a>
                            <br>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
