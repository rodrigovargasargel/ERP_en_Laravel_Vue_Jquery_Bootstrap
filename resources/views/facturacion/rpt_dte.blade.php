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
                    <strong>Informe de DTE emitidos Libro de Ventas</strong>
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
                            <h5><i class="fa fa-money"></i> Libro de Ventas - DTE emitidos</h5>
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
                                            <th>Clasificacion</th>
                                            <th>Tipo DTE</th>
                                            <th>N° DTE</th>
                                            <th>Fecha DTE</th>
                                            <th>Monto Neto </th>
                                            <th>Iva </th>
                                            <th>Total </th>
                                             <?php
                                                $total_neto=0;
                                                $total_iva=0;
                                                $total_total=0;
                                             ?>
                                            </thead>
                                            <tbody>
                                            @foreach($nc as $notas)
                                                <?php
                                                        if (($notas->DevolucionAmount >0 )||($notas->DevolucionAmount != null)){
                                                            $ivanc=$notas->DevolucionAmount*0.19;
                                                            $netonc=$notas->DevolucionAmount-$ivanc;
                                                        }

                                                ?>
                                                <tr>
                                                    <td class="text-danger">{{@$notas->factura->cliente->nombre}}</td>
                                                    <td class="text-danger">{{@$notas->factura->cliente->rut}}</td>
                                                    <td class="text-danger">{{@$notas->factura->clasificacion->nombre}}</td>
                                                    <td class="text-danger"><strong>NC</strong></td>
                                                    <td class="text-danger">{{@$notas->NumeroDocumento}}</td>
                                                    <td class="text-danger">{{@$notas->FechaDevolucion}}</td>

                                                    <td class="text-danger">{{round( $netonc*-1, 0, PHP_ROUND_HALF_UP)}}</td>
                                                    <td class="text-danger">{{round( $ivanc*-1, 0, PHP_ROUND_HALF_UP)}}</td>
                                                    <td class="text-danger">{{@$notas->DevolucionAmount*-1}}</td>
                                                     <?php
                                                     $total_neto=$total_neto-($notas->DevolucionAmount/1.19);
                                                     $total_iva=$total_iva-($notas->DevolucionAmount - (round($notas->DevolucionAmount/1.19 )));
                                                     $total_total=$total_total-$notas->DevolucionAmount;
                                                     ?>
                                                </tr>

                                            @endforeach
                                                @foreach($facturas as $factura)
                                                    <tr>
                                                        <td>{{@$factura->cliente->nombre}}</td>
                                                        <td>{{@$factura->Rut}}-{{@$factura->cliente->dv}}</td>
                                                        <td>{{@$factura->clasificacion->nombre}}</td>
                                                        <td>{{@$factura->cliente->tipoClientes->nombre}}</td>
                                                        <td>{{@$factura->NumeroDocumento}}</td>
                                                        <td>{{@$factura->FechaFacturacion}}</td>
                                                        <td>{{round( @$factura->detalle->sum('Valor'), 0, PHP_ROUND_HALF_UP)}}</td>
                                                        <td>{{round( @$factura->detalle->sum('Valor') *0.19, 0, PHP_ROUND_HALF_UP) }}</td>
                                                        <td>{{round( @$factura->detalle->sum('Total'), 0, PHP_ROUND_HALF_UP)}}</td>


                                                    </tr>
                                                        <!--

                                                        @if($factura->EstatusFacturacion==2)
                                                               @if(@$factura->devoluciones->DevolucionAnulada==0)
                                                                   <tr>
                                                                    <td class="text-danger">{{--@$factura->cliente->nombre}}</td>
                                                                    <td class="text-danger">{{@$factura->Rut}}</td>
                                                                       <td></td>
                                                                       <td class="text-danger">Nota de Crédito</td>
                                                                    <td class="text-danger">{{@$factura->devoluciones->NumeroDocumento}}</td>

                                                                    <td class="text-danger">{{@$factura->create_at}}</td>
                                                                    <td class="text-danger">{{round((round(@$factura->devoluciones->DevolucionAmount, 0, PHP_ROUND_HALF_UP)/1.19)) * -1}}</td>
                                                                       <td class="text-danger">{{(round(@$factura->devoluciones->DevolucionAmount) - round(@$factura->devoluciones->DevolucionAmount/1.19 ))*-1 }}</td>
                                                                    <td class="text-danger">{{round( @$factura->devoluciones->DevolucionAmount, 0, PHP_ROUND_HALF_UP) * -1--}}</td>
                                                                   </tr>
                                                                   <?php
                                                                 //  $total_neto=$total_neto-($factura->devoluciones->DevolucionAmount/1.19);
                                                                 //  $total_iva=$total_iva-($factura->devoluciones->DevolucionAmount - (round($factura->devoluciones->DevolucionAmount/1.19 )));
                                                                 //  $total_total=$total_total-$factura->devoluciones->DevolucionAmount;
                                                                   ?>
                                                                @endif
                                                             @endif
                                                         -->
                                                        <?php
                                                            $total_neto=$total_neto+$factura->detalle->sum('Valor');
                                                            $total_iva=$total_iva+($factura->detalle->sum('Valor')*0.19);
                                                            $total_total=$total_total+$factura->detalle->sum('Total');
                                                          ?>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Neto</td>
                                                        <td>Total IVA</td>
                                                        <td>Total</td>
                                                    </tr>
                                                    <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>{{number_format($total_neto,0,',','.')}}</td>
                                                    <td>{{number_format($total_iva,0,',','.')}}</td>
                                                    <td>{{number_format($total_total,0,',','.')}}</td>
                                                    </tr>
                                            </tfoot>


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
                        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
                        pageLength: 500,
                        order: [[0, "asc"]],
                        responsive: true,
                        dom: '<"html5buttons"B>lTfgitp',
                        sum: 5,
                        buttons: [

                            {extend: 'excel', title: 'Libro de Ventas'},
                            {extend: 'pdf', title: 'Libro de Ventas'},


                        ],


                    });


                });


            </script>
@endsection