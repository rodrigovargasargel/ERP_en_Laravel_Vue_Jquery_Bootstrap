@extends('layouts.app')
@section('title')
    Nota de Venta
@endsection
@section('content')
    <?php
    if (isset($cliente_old)){
        $clienteold=$cliente_old;
    }
    else{
        $clienteold="";
    }
    use Carbon\Carbon;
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
                    <strong>Pagos</strong>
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
                            <h5><i class="fa fa-bell"></i>  Documentos Impagos Vencidos </h5>
                        </div>



                        <div class="ibox-content table-responsive">

                            <table class="table  table-bordered table-striped dataTables-example "  id="dataTables-example" >
                                <thead>
                                <tr>

                                    <th>Cliente</th>
                                    <th>Num Doc</th>
                                    <th>Fecha_Doc</th>
                                    <th>Fecha_vencimiento</th>
                                    <th>Monto Total</th>
                                    <th>Monto Pagado</th>
                                    <th>Anulado</th>
                                    <th>Total Deuda</th>


                                </tr>
                                </thead>
                                <tbody>


                                    @foreach($facturas as $index=>$factura)

                                                <?php
                                                $fecha1=Carbon::parse($factura->FechaFacturacion);
                                                $fecha1=$fecha1->format('d-m-Y');
                                                $fecha2=Carbon::parse($factura->FechaVencimiento);
                                                $fecha2=$fecha2->format('d-m-Y');
                                                $pagos=0;
                                                $neto=0;
                                                $total=0;
                                                $saldo=0;
                                                $afavor=0;
                                                $total_pagos=0;

                                                ?>

                                                <tr>

                                                    <td>
                                                        <small>{{$factura->nombre}}</small>
                                                    </td>
                                                    <td >
                                                        <small>{{$factura->NumeroDocumento}} </small>
                                                    </td>
                                                    <td >
                                                        <small>{{$fecha1}}</small>
                                                    </td>
                                                    <td >
                                                        <small>{{$fecha2}}</small>
                                                    </td>
                                                    <td align="right">
                                                        <small>{{round( $factura->TOTAL, 0, PHP_ROUND_HALF_UP)}} </small>
                                                    </td>
                                                    <td  align="right">
                                                        <small>{{round( $factura->monto_pagado, 0, PHP_ROUND_HALF_UP)}}  </small>
                                                    </td>
                                                    <td  align="right">
                                                        {{round( $factura->anulado, 0, PHP_ROUND_HALF_UP)}}
                                                    </td>

                                                    <td  align="right">

                                                        <small>{{round( $factura->Deuda, 0, PHP_ROUND_HALF_UP)}} </small>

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
        @endsection
        @section('mijava')
            <script>
                $(document).ready(function() {

                    // $('.footable').footable();
                    // $('.footable2').footable();

                    $('.dataTables-example').DataTable({

                        pageLength: 50,
                        order: [[0, "desc"]],
                        responsive: true,
                        dom: '<"html5buttons"B>lTfgitp',
                        sum: 5,
                        buttons: [

                            {extend: 'excel', title: 'Documentos Adeudados'},
                            {extend: 'pdf', title: 'Documentos Adeudados'},


                        ],


                    });


                });


            </script>
@endsection