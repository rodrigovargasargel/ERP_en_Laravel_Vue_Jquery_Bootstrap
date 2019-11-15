@extends('layouts.app')
@section('title')
    Traslados
@endsection
@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Inventarios</a>
                </li>
                <li class="active">
                    <strong>Traslados</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/inventarios/traslado_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5><i class="fa fa-exchange"></i>  Lista de Traslados Efectuados</h5>

                    </div>
                    <div class="ibox-content">


                        <div class="table-responsive">
                            <table class="footable table table-stripped" data-page-size="8" data-filter=#filter" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Fecha</th>
                                    <th>Bodega Origen</th>
                                    <th>Bodega Destino</th>
                                    <th>Responsable</th>
                                    <th>Observaciones y Comentarios</th>
                                    <th>Accion(s)</th>
                                    <th data-hide="all"></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($consulta as $compra)
                                    <tr>
                                        <td>
                                            <small> {{$compra->id}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->fecha}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->bodega_origen->nombre}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->bodega_destino->nombre}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->usuario->nombre}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->motivo}}</small>
                                        </td>



                                        <td><small>
                                                @if($compra->estado ==1)
                                                    <a href="{{ url('/inventarios/compras_editar/'.$compra->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                                                <!-- <a class="del" id="{{$compra->id}}" href="#" ><i class=" text-danger fa fa-trash" title="Eliminar Registro "></i></a> ||-->

                                                    <a href="{{ url('/inventarios/compras_detalle_nuevo/'.$compra->id) }}" ><i class="fa fa-fast-forward" title="Editar Registro"></i></a>
                                                @else
                                                    <a data-toggle="modal" data-target="#myModal2"  data-id="{{$compra->id}}" class="open-Modal2"> <i class="fa fa-upload text-primary " title="Adjuntar Archivo"></i></a>


                                                @endif


                                            </small>
                                        </td>
                                        <td>
                                            @foreach($compra->detalle as $detalle)
                                                {{$detalle->producto->marca->nombre}} {{$detalle->producto->modelo->nombre}} -{{$detalle->mac_serie}} => {{$detalle->cantidad}} Unidades<br>
                                                @endforeach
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
            $(document).ready(function() {

                $('.footable').footable();


            });
        </script>
    @endsection