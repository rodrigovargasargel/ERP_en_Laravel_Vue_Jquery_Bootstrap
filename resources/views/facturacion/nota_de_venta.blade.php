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

                         <table class="table  table-bordered table-striped dataTables-example "  >
                            <thead>
                            <tr>
                                <th>Id</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Monto</th>
                                <th>Numero_oc</th>
                                <th>Responsable</th>
                                <th>Numero_hes</th>
                                <th>Nro. Doumento</th>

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
                                            <small>{{number_format($compra->nota_venta_detalle->sum('total'),0,',','.')}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->numero_oc}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->responsable->nombre}}</small>
                                        </td>

                                        <td>
                                            <small>{{$compra->numero_hes}} : </small>
                                            @if ($compra->numero_hes > 0)
                                                @foreach($compra->hes as $hes)
                                                    {{$hes->num_hes}} -
                                                    @endforeach

                                                @endif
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

                                    </tr>
                                @endforeach
                            @else
                                <tr><td colspan="5">{{$consulta}}</td></tr>
                            @endif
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
                order: [[ 0, "desc" ]],
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Notas de Venta de Teledata'},
                    {extend: 'pdf', title: 'Notas de Venta de Teledata'},


                ]

            });

        });



    </script>
    @endsection

