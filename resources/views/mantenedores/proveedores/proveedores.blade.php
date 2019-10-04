@extends('layouts.app')
@section('title')
    Proveedores
@endsection
@section('content')

    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Mantenedores</a>
                </li>
                <li class="active">
                    <strong>Proveedores</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/mantenedores/proveedores_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Lista de Proveedores Disponibles</h5>

                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>RUT</th>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Contacto</th>
                                    <th>Correo</th>
                                    <th>Accion(s)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($consulta as $proveedor)
                                    <tr>
                                        <td>
                                            {{$proveedor->id}}
                                        </td>
                                        <td>
                                            {{$proveedor->rut}}-{{$proveedor->dv}}
                                        </td>
                                        <td>
                                            {{$proveedor->nombre}}
                                        </td>
                                        <td>
                                            {{$proveedor->direccion}}
                                        </td>
                                        <td>
                                            {{$proveedor->contacto}}
                                        </td>
                                        <td>
                                            {{$proveedor->correo}}
                                        </td>

                                        <td>
                                            <a href="{{ url('/mantenedores/proveedores_editar/'.$proveedor->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                                            <a href="{{ url('/mantenedores/proveedores_eliminar/'.$proveedor->id) }}" ><i class="text danger fa fa-trash" title="Eliminar Registro "></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('mijava')
    <script>
        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Ubicaciones de Teledata'},
                    {extend: 'pdf', title: 'Ubicaciones de Teledata'},

                    {extend: 'print',
                        customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                        }
                    }
                ]

            });

        });

    </script>
@endsection


