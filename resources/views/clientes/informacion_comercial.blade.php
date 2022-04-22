@extends('layouts.app')
@section('title')
    Informacion Comercial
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
                    <a>Clientes</a>
                </li>
                <li class="active">
                    <strong>Información Comercial</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">

            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Información Comercial de Clientes con servicios activos</h5>

                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Rut</th>
                                    <th>Nombre Titular</th>
                                    <th>Clase Cliente</th>
                                    <th>Forma de Pago</th>
                                    <th>Teléfono 1</th>
                                    <th>Correo</th>
                                    <th>Tipo Facturación</th>
                                    <th>Servicio</th>
                                    <th>Persona a Cargo</th>
                                    <th>Telefono 2</th>
                                    <th>Fecha Contrato</th>
                                    <th>Mes Contrato</th>
                                    <th>Año Contrato</th>
                                    <th>Plan</th>
                                    <th>Renta UF</th>
                                    <th>Estado</th>


                                </tr>
                                </thead>
                                <tbody>
                                @foreach($informacion_comercial as $cont=>$cliente)
                                    <tr>
                                        <td>
                                            {{@$cliente->Rut}}-{{@$cliente->dv}}
                                        </td>
                                        <td>
                                            {{@$cliente->nombre}}
                                        </td>
                                        <td>
                                            {{@$cliente->clase_cliente}}

                                        </td>
                                        <td>
                                            {{@$cliente->fpago}}
                                        </td>
                                        <td>
                                            {{@$cliente->telefono1}}
                                        </td>
                                        <td>
                                            {{@$cliente->correo}}
                                        </td>
                                        <td>
                                            {{@$cliente->descripcion}}
                                        </td>
                                        <td>
                                            {{@$cliente->codigo}}
                                        </td>
                                        <td>
                                            {{@$cliente->encargado_servicio}}
                                        </td>
                                        <td>
                                            {{@$cliente->telefono2}}
                                        </td>
                                        <td>
                                            {{@$cliente->fecha_creacion}}
                                        </td>
                                         <td>
                                            {{@$cliente->mes_creacion}}
                                        </td>
                                         <td>
                                            {{@$cliente->año_creacion}}
                                        </td>
                                        <td>
                                            {{@$cliente->PLAN}}
                                        </td>
                                        <td>
                                            {{@$cliente->Valor}}
                                        </td>
                                        <td>
                                            {{@$cliente->estado}}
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
                "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
                pageLength: 500,
                responsive: true,
                order: 2,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Clientes de Teledata'},
                    {extend: 'pdf', title: 'Clientes de Teledata'},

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

