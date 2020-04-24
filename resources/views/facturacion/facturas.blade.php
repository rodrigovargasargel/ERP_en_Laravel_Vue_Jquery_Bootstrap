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
                    <strong>Docuemtos Emitidos</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
           <!-- <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/facturacion/nota_de_venta_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>-->
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5><i class="glyphicon glyphicon-list-alt"></i>  Documentos Emitidos</h5>

                    </div>
                    <div class="ibox-content table-responsive">

                        <table class="table  table-bordered table-striped dataTables-example "  >
                            <thead>
                            <tr>

                                <th>Id</th>
                                <th>Fecha</th>
                                <th>Tipo Documento</th>
                                <th>Cliente</th>
                                <th>Neto</th>
                                <th>Total</th>
                                <th>Pagos</th>
                                <th>saldo</th>
                                <th>Num Docs</th>
                                <th>Acciones</th>
                                <!--<th>Responsable</th>
                               <th>Numero_hes</th>
                               <th>Acciones</th>-->

                            </tr>
                            </thead>
                            <tbody>

                                @foreach($facturas as $index=>$factura)
                                    <?php
                                    $fecha1=Carbon::parse($factura->FechaFacturacion);
                                    $fecha1=$fecha1->format('d-m-Y');
                                    $pagos=0;
                                    $neto=0;
                                    $total=0;

                                    if ($factura->detalle != null){
                                        //var_dump($factura->detalle);

                                        $neto=$factura->detalle->sum('Valor');
                                       // $cantidad=$factura->detalle->sum('Cantidad');
                                        //$monto=$cantidad*$neto;
                                        //$iva=$monto*0.19;
                                        //$total=$monto+$iva;
                                        //$total=round( $total, 0, PHP_ROUND_HALF_UP);
                                        //$neto=round( $neto, 0, PHP_ROUND_HALF_UP);
                                        $total=$factura->detalle->sum('Total');
                                        $pagos=$factura->pagos->sum('Monto');
                                    }

                                    else{
                                        $neto=0;
                                        $total=0;
                                        $pagos=0;

                                    }
                                    if ($factura->pagos != null){
                                        $pagos=$factura->pagos->sum('Monto');
                                        $saldo=$total-$pagos;
                                        $saldo=round( $saldo, 0, PHP_ROUND_HALF_UP);
                                    }
                                    else{
                                        $pagos=0;
                                        $saldo=0;
                                    }

                                    if($factura->EstatusFacturacion==2){
                                        $estilo='text-danger';
                                        $saldo="";
                                        $pagos="";
                                    }

                                    else{
                                        $estilo='text-dark';
                                    }




                                    ?>
                                    <tr class="  {{$estilo}}">
                                        <td class="{{$estilo}}">
                                            <small> {{$factura->Id}}</small>
                                        </td>
                                        <td class="{{$estilo}}">
                                            <small>{{$fecha1}}</small>
                                        </td>
                                        <td class="{{$estilo}}">
                                            <small>{{$factura->tipo->nombre}}</small>
                                        </td>
                                        <td class="{{$estilo}}">
                                            <small>{{$factura->cliente->nombre}}</small>
                                        </td>
                                       <td>
                                            <small>{{number_format($neto,0,',','.')}} </small>
                                        </td>
                                        <td class="{{$estilo}}">
                                            <small>{{number_format($total,0,',','.')}} </small>
                                        </td>


                                        <td class="{{$estilo}}">
                                            @if($pagos > 0)
                                               <a href="#" title="Ver Pagos" onclick="modal_pagos()" id="{{$index}}"> <small><i class="fa fa-eye"></i> {{number_format($pagos,0,',','.')}} </small></a>
                                                @else
                                                <small>{{$pagos}} </small>
                                                @endif
                                        </td>
                                        <td class="{{$estilo}}">
                                            @if($saldo != 0)
                                            <small>{{number_format($saldo,0,',','.')}} </small>
                                                @else
                                                <small>{{$saldo}} </small>
                                            @endif
                                        </td>
                                         <td>
                                             <small> <a href="{{$factura->UrlPdfBsale}}" title="ver documento" target="_blank"><i class="fa fa-file-pdf-o"></i> {{$factura->NumeroDocumento}}</a></small>
                                             @if ($factura->devoluciones != null)
                                               |  <small class="text-danger"> <a href="{{$factura->devoluciones->UrlPdfBsale}}" title="ver NC" target="_blank"><i class="text-danger">NC{{$factura->devoluciones->NumeroDocumento}}</i></a></small>

                                             @endif
                                         </td>
                                        <td>
                                            @if($factura->EstatusFacturacion!=2)
                                            <a href="#"  title="Enviar Documento al Cliente"  onclick="enviar_documento({{$factura->Id}})" class="badge badge-success" > <i class="fa fa-send-o"></i></a>
                                            <a href="#" class="badge badge-mint text-danger  "  title="Generar Nota de Credito" onclick=""><i class="fa fa-warning"> </i></a>
                                            @endif
                                        </td>


                                        <!-- <td>
                                            <small>



                                                        <a href="{{$factura->UrlPdfBsale}}" title="ver documento" target="_blank"><i class="fa fa-file-pdf-o"> {{$factura->NumeroDocumento}}</i></a> ||
                                                        <a href="#"  title="Enviar Documento al Cliente"  onclick="enviar_documento({{$factura->Id}})" class="badge badge-success" > <i class="fa fa-send-o"></i></a>


                                                    <a href="#" class="badge badge-default"  title="Vista Previa" onclick="genera_factura_previa({{$factura->Id}})"><i class="fa fa-eye"></i></a> ||
                                                    <a href="#" class="badge badge-primary  "  title="Emitir Factura" onclick="genera_factura({{$factura->Id}})"><i class="fa fa-dollar"></i></a> ||
                                                    <a href="#" class="badge badge-mint text-danger  "  title="Eliminar Nota Venta" onclick="elimina_nv({{$factura->Id}})"><i class="fa fa-trash"> </i></a>



                                            </small>
                                        </td>-->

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
                order: [[ 0, "desc" ]],
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Notas de Venta de Teledata'},
                    {extend: 'pdf', title: 'Notas de Venta de Teledata'},


                ]

            });

        });

        function genera_factura(id) {
            //  alert(id);
            var rvid=id;

            swal({
                    title: "Estas seguro de Facturar?",
                    text: "se generará un documento en Bsale y en SII!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#5cb85c",
                    confirmButtonText: "Sí, Generar Documento!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //console.log('holaa: '+ (dis.name));
                        $.get("/facturacion/facturar_nota_venta/"+rvid+"/1", function (response) {
                            // console.log(response.success)
                            swal("Exito!", "se ha generado el documento exitosamente.", "success");
                            window.location.href="{{ url('/facturacion/nota_de_venta') }}";
                        });


                    } else {
                        swal("Cancelado", "Se conserva estado de nota de venta", "error");
                    }
                });
        }
        function genera_factura_previa(id){
            var rvid=id;
            swal('Espere','Se va a generar una vista previa del documento','warning')
            $.get("/facturacion/facturar_nota_venta/"+rvid+"/2", function (response) {
                //  console.log(response.url);
                // console.log(response.arr);
                var win = window.open(response.url, '_blank');
                win.focus();
                // $(dis).closest('tr').remove();
            });
        }

        function enviar_documento(id_factura) {

            var rvid=id_factura;

            swal({
                    title: "Estas seguro de Enviar?",
                    text: "Se Enviará un e-mail al cliente",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#5cb85c",
                    confirmButtonText: "Sí, Enviar Documento!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //console.log('holaa: '+ (dis.name));
                        $.get("/facturacion/enviar_documento/"+rvid+"", function (response) {
                            // console.log(response.success)
                            swal("Exito!", "se ha enviado el documento exitosamente.", "success");

                        });


                    } else {
                        swal("Cancelado", "Se conserva estado de nota de venta", "error");
                    }
                });
        }

        function elimina_nv(id_nv){

            var rvid=id_nv;

            swal({
                    title: "¿Eliminar?",
                    text: "Se Borrará el registro de Nota de Venta",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#5cb85c",
                    confirmButtonText: "Sí, Eliminar!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //alert(rvid);
                        //console.log('holaa: '+ (dis.name));
                        $.get("/facturacion/eliminar_nv/"+rvid+"", function (response) {
                            // console.log(response.success)
                            if (response.Success===true){
                                swal("Eliminado!", "se ha borrado el el registro.", "success");
                                window.location.href="{{ url('/facturacion/nota_de_venta') }}";

                            }
                            else{
                                swal("Error!", "No se ha podiro eliminar el registro.", "error");
                            }


                        });


                    } else {
                        swal("Cancelado", "Se conserva estado de nota de venta", "error");
                    }
                });

        }



    </script>
@endsection