@extends('layouts.app')
@section('title')
    Nota de Venta
@endsection
@section('content')
    <?php
    use Carbon\Carbon;
    //$carbon = new \Carbon\Carbon();
    ?>


    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Facturacion</a>
                </li>
                <li class="active">
                    <strong>Nota de Ventas</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/facturacion/nota_de_venta_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5><i class="glyphicon glyphicon-list-alt"></i>  Notas de Ventas Ingresadas</h5>

                    </div>
                    <div class="ibox-content">
                        <div class="ibox-content">
                         <input type="text" class="form-control input-sm m-b-xs" id="filter"    placeholder="Search in table">
                         <table class="footable table table-bordered table-striped data-table toggle-arrow-tiny"  >
                            <thead>
                            <tr>
                                <th data-toggle="true">Id</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Numero_oc</th>
                                <th>Responsable</th>
                                <th>Numero_hes</th>
                                <th>Estado</th>
                                <th data-hide="all"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($consulta != "No hay registros")
                                @foreach($consulta as $compra)
                                    <?php
                                    $fecha1=Carbon::parse($compra->fecha);
                                    $fecha1=$fecha1->format('d-m-Y');
                                    ?>
                                    <tr>
                                        <td>
                                            <small> {{$compra->id}}</small>
                                        </td>
                                        <td>
                                            <small>{{$fecha1}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->cliente->nombre}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->numero_oc}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->responsable->nombre}}</small>
                                        </td>

                                        <td>
                                            <small>{{$compra->numero_hes}}</small>
                                        </td>

                                        <td>
                                            <small>
                                            @if($compra->estatus_facturacion ==1)
                                                <!--  <a href="{--{ url('/inventarios/compras_editar/'.$compra->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                                                 <a class="del" id="{--{$compra->id}}" href="#" ><i class=" text-danger fa fa-trash" title="Eliminar Registro "></i></a> ||-->
                                                   @if($compra->factura != null)
                                                      <a href="{{$compra->factura->UrlPdfBsale}}" target="_blank"><i class="fa fa-file-pdf-o"> {{$compra->factura->NumeroDocumento}}</i></a>
                                                    @else
                                                       no hay factura asociada
                                                    @endif
                                                @else

                                                    <span class="badge badge-success"><i class="fa fa-check"></i> Realizado</span>
                                                @endif


                                            </small>
                                        </td>

                                        <td>

                                            <table class="table able-striped table-bordered table-hover table-condensed">
                                                <thead>
                                                <tr>
                                                    <td>&nbsp;</td> <td>&nbsp;</td>
                                                    <td><small class="text-success"> Concepto</small></td>
                                                    <td><small  class="text-success">Cantidad / Unidades</small></td>
                                                    <td><small  class="text-success">Precio</small></td>
                                                    <td><small  class="text-success">Descuento</small></td>
                                                    <td><small  class="text-success">Total</small></td>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $suma_total=0;
                                                ?>
                                                @foreach($compra->nota_venta_detalle as $detalle)
                                                    <tr>
                                                        <td >&nbsp;</td> <td>&nbsp;</td><td><small class="text-muted">{{$detalle->concepto}} </small></td>
                                                        <td><small class="text-muted">{{$detalle->cantidad}} Unidades</small></td><td><small class="text-muted">{{number_format($detalle->precio,0,',','.')}}</small></td>
                                                        <td><small class="text-muted">{{number_format($detalle->descuento,0,',','.')}}</small></td>
                                                        <td><small class="text-muted">{{number_format($detalle->total,0,',','.')}}</small></td>
                                                        <?php
                                                        $suma_total=($suma_total+$detalle->total);
                                                        ?>

                                                    </tr>
                                                @endforeach
                                                <tr><td colspan="6" ><strong class="pull-right">TOTAL: </strong></td><td><strong>{{number_format($suma_total,0,',','.')}}</strong></td></tr>
                                                </tbody>
                                            </table>

                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr><td colspan="5">{{$consulta}}</td></tr>
                            @endif
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="7">
                                    <ul class="pagination pull-right"></ul>
                                </td>
                            </tr>
                            </tfoot>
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
            $('.footable2').footable();

        });
    </script>
    @endsection

