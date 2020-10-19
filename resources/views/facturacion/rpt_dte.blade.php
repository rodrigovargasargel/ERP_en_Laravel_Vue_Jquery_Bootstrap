@extends('layouts.app')
@section('title')
    Informe de DTE Emitidos
@endsection
@section('content')
    <?php

    use Carbon\Carbon;
    setlocale(LC_ALL,"es_ES");
    Carbon::setLocale('es');
    $total_saldo=0;
    $total_afavor=0;
    $total_facturado=0;
    //$carbon = new \Carbon\Carbon();
    ?>


    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li>
                    <a>Facturacion</a>
                </li>
                <li class="active">
                    <strong>Informe de DTE emitidos</strong>
                </li>
            </ol>
        </div>

    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">

                    <div class="ibox-title">
                        <div class="col-lg-5">
                            <h5><i class="fa fa-money"></i>  DTE emitidos</h5>
                        </div>

                        <div class="col-lg-7">
                            <form name="filtro" method="post" action="{{ url('facturacion/rpt_dte_filtro') }}">
                                {{csrf_field()}}
                                <input type="date" name="fecha_inicio">
                                <input type="date" name="fecha_fin">
                                <input type="submit" name="Enviar" value="Aceptar">

                            </form>
                        </div>
                        <div>
                            @if (count($errors)>0)
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach($errors->all() as $error)
                                            <li>{{$error}}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>


                        <div class="ibox-content table-responsive">
                            @if($facturas != "Seleccione un Rango de fechas")
                                <div class="row">
                                    <div class="table-responsive">
                                        <table class="table  table-bordered table-striped dataTables-example "  id="dataTables-example" >
                                            <thead>
                                            <th>Cliente</th>
                                            <th>RUT</th>
                                            <th>N° DTE</th>
                                            <th>Tipo DTE</th>

                                            <th>Fecha DTE</th>
                                            <th>Fecha Venc</th>
                                            <th>Monto DTE</th>

                                            </thead>
                                            <tbody>
                                                @foreach($facturas as $factura)
                                                    <tr>
                                                        <td>{{@$factura->cliente->nombre}}</td>
                                                        <td>{{@$factura->Rut}}</td>
                                                        <td>{{@$factura->NumeroDocumento}}</td>
                                                        <td>{{@$factura->TipoFactura}}</td>
                                                        <td>{{@$factura->FechaFacturacion}}</td>
                                                        <td>{{@$factura->FechaVencimiento}}</td>
                                                        <td>{{@$factura->detalle->sum('Total')}}</td>


                                                    </tr>
                                                    @endforeach
                                            </tbody>

                                        </table>

                                    </div>
                                </div>
                            @endif





                        </div>

                </div>
            </div>
        </div>
    </div>
        @endsection
        @section('mijava')
            <script>
                $(document).ready(function() {

                    // $('.footable').footable();
                    // $('.footable2').footable();

                    $('.dataTables-example').DataTable({

                        pageLength: 25,
                        order: [[0, "asc"]],
                        responsive: true,
                        dom: '<"html5buttons"B>lTfgitp',
                        sum: 5,
                        buttons: [

                            {extend: 'excel', title: 'Documentos Pagados'},
                            {extend: 'pdf', title: 'Documentos Pagados'},


                        ],


                    });


                });


            </script>
@endsection