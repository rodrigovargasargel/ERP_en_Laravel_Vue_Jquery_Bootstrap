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
                    <a>servicios</a>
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
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Informe de Servicios </h5>

                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>RUT</th>
                                    <th>Nombre Cliente</th>
                                    <th>Servicio</th>
                                    <th>Código</th>
                                    <th>Grupo</th>
                                    <th>Conexión</th>
                                    <th>Direccion </th>
                                    <th>Valor UF</th>
                                    <th>Estado</th>
                                    <th>Fecha Creación</th>
                                    <th>Año Crea</th>
                                    <th>Mes Crea</th>
                                   <th>Fecha Desact</th>
                                    <th>Año Desact</th>
                                    <th>Mes Desact</th>
                                    <th>último Cobro</th>
                                    <th>Año U. Cobro</th>
                                    <th>Mes U. Cobro</th>
                                    <th>Plan</th>
                                    <th>Velocidad</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($servicios as $cont=>$servicio)
                                    <tr>
                                        <td>
                                            {{$servicio->id}}
                                        </td>
                                        <td>
                                            {{$servicio->Rut}}-{{$servicio->dv}}
                                        </td>
                                        <td>
                                            {{$servicio->nombre}}
                                        </td>
                                        <td>
                                            {{$servicio->descripcion}}
                                        </td>
                                        <td>
                                            {{$servicio->codigo}}
                                        </td>
                                         <td>
                                            {{$servicio->grupo}}
                                        </td>
                                        <td>
                                            {{$servicio->conexion}}
                                        </td>
                                        <td>
                                            {{$servicio->Direccion}}
                                        </td>
                                        <td>
                                            {{$servicio->Valor}}
                                        </td>
                                        <td>
                                            {{$servicio->estado}}
                                        </td>
                                      <td>
                                            {{$servicio->fecha_creacion}}
                                        </td>
                                        <td>
                                            {{$servicio->año_creacion}}
                                        </td>
                                        <td>
                                            {{$servicio->mes_creacion}}
                                        </td>
                                       <td>
                                            {{$servicio->FechaInicioDesactivacion}}
                                        </td>
                                        <td>
                                            {{$servicio->año_desactivacion}}
                                        </td>
                                        <td>
                                            {{$servicio->mes_desactivacion}}
                                        </td>
                                        <td>
                                            {{$servicio->FechaUltimoCobro}}
                                        </td>

                                        <?php
                                        $fecha1=Carbon::parse($servicio->FechaUltimoCobro);
                                        $mes_actual= $fecha1->format('m');
                                            $ano=$fecha1->format('Y');
                                        $fecha1=$fecha1->format('d-m-Y');
                                        ?>
                                        <td>{{$ano}}</td>
                                        <td>{{$mes_actual}}</td>
                                        <td>
                                            {{$servicio->PLAN}}
                                        </td>
                                        <td>
                                            {{$servicio->Velocidad}}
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

                    {extend: 'excel', title: 'Servicios de Teledata'},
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

