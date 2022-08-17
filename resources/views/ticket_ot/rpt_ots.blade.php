@extends('layouts.app')
@section('title')
    Informe de Servicios :)
@endsection
@section('content')

    <?php

    use Carbon\Carbon;
    Carbon::setLocale('es');
    //$carbon = new \Carbon\Carbon();


    ?>

    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Ordendes de Trabajo</a>
                </li>
                <li class="active">
                    <strong>Informes</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">

        </div>
    </div>
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                
            </div>
            <div class="row">
                <table class="table">
                    <thead>
                        <th>Técnico Asigano</th>
                        <th>Asignado y Agendado</th>
                        <th>Ejecutado</th>
                        <th>Cerrado</th>
                    </thead>
                </table>
            </div>
        </div>    

    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Informe de Ordenes de Trabajo </h5>

                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id OT</th>
                                    <th>Tipo Visita</th>
                                    <th>Cliente</th>
                                     <th>Servicio</th>
                                    <th>Fecha Creacion</th>
                                    <th>Año Crea</th>
                                    <th>Mes Crea</th>
                                    <th>Creado por</th>
                                    <th>Asignado a</th>
                                    <th>Estado</th>
                                    
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($servicios as $cont=>$servicio)
                                    <tr>
                                        <td>
                                            {{@$servicio->num_ot}}
                                        </td>
                                        <td>
                                            {{@$servicio->tipo_visita}}
                                        </td>
                                        <td>
                                            {{@$servicio->cliente}}
                                        </td>
                                        <td>
                                            {{$servicio->Servicio}}
                                        </td>
                                        <td>
                                            {{@$servicio->fecha_crea}}
                                        </td>
                                        <td>
                                            {{@$servicio->año_crea}}
                                        </td>
                                        <td>
                                            {{@$servicio->mes_crea}}
                                        </td>
                                        <td>
                                            {{@$servicio->creador_ot}}
                                        </td>
                                      <td>
                                            {{@$servicio->responsable_ot}}
                                        </td>
                                         <td>
                                            {{@$servicio->estado}}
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
                pageLength: 1000,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Ordenes de Trabajo de Teledata'},
                    {extend: 'pdf', title: 'Servicios de Teledata'},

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
