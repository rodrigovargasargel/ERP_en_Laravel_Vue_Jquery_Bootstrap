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
                    <strong>Documentos Emitidos</strong>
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
                        <h5><i class="fa fa-files-o"></i>  Documentos Emitidos</h5>

                        <div id="filtro" class="pull-right">
                            <form name="filtro" method="post" action="{{ url('/minor') }}">
                                {{csrf_field()}}
                                <select class="selectpicker" name="cliente" id="cliente" data-live-search="true" onchange="carga_servivio(this)" >
                                    <option value="">-Digite y Seleccione Cliente-</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{$cliente->rut}}" rut="{{$cliente->rut}}">{{$cliente->nombre}} - {{$cliente->rut}}</option>
                                    @endforeach
                                </select>
                                ||
                                <select class="selectpicker" name="plazo">
                                   <option value="15">últimos 15 dias</option>
                                    <option value="15">últimos 30 dias</option>
                                    <option value="15">últimos 45 dias</option>
                                    <option value="15">últimos 60 dias</option>
                                    <option value="15">últimos 90 dias</option>
                                </select>

                                ||
                                <input type="submit" class="ladda-button mimin-spinner btn btn-primary" value="Filtrar"   >
                            </form>
                        </div>

                    </div>
                    <div class="ibox-content table-responsive">

                        <table class="table  table-bordered table-striped dataTables-example "  id="dataTables-example" >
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
                                               <a href="#" title="Ver Pagos"  data-toggle="modal" data-target="#myModal2" onclick="modal_pagos(this)" id="{{$index}}"> <small><i class="fa fa-eye"></i> {{number_format($pagos,0,',','.')}} </small></a>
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
                                            <a href="#" class="badge badge-mint text-danger  "  title="Generar Nota de Crédito" onclick=""><i class="fa fa-reply"> </i></a>
                                                @if($saldo >1)
                                                    <a href="#" class="badge badge-primary"  data-toggle="modal" data-target="#myModal"  data-id="{{$factura->Id}}" class="open-Modal" title="Ingresar Pago" onclick=""><i class="fa fa-dollar"> </i></a>
                                                @endif
                                            @else
                                                <a href="#" class="badge badge-mint text-info  "  title="Generar Nota de Dédito" onclick="emitir_nd({{$factura->Id}})"><i class="fa fa-mail-forward"> </i></a>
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
                            <tfoot>
                            <tr><td colspan="4"></td><td id="tot_neto"></td><td id="tot_tot"></td><td id="tot_pago"></td><td id="tot_saldo"></td><td></td><td></td></tr>
                            </tfoot>

                        </table>

                        <div class="modal inmodal" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content animated bounceInRight">

                                    <div class="modal-header">
                                       <h2> <i class="fa fa-dollar"> Efectuar Pago</i></h2>
                                    </div>
                                    <div class="modal-body">
                                        <h3>Monto a pagar: $33.456</h3>

                                        <div class="dropbox">
                                            <input type="number"  class="form-control" placeholder="Ingrese pago" name="montopago" id="montopago">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Guardar Pago</button>
                                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal inmodal" id="myModal2" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content animated flipInY">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                                        <h4 class="modal-title">PAGOS</h4>
                                        <small class="font-bold" id="lbl_cliente"></small>
                                    </div>
                                    <div class="modal-body">
                                        <div class="table-responsive">
                                            <table class="table table-responsive table-bordered ">
                                                <th><tr>
                                                    <td>ID</td>
                                                    <td>Fecha Pago</td>
                                                        <td>Fecha Doc</td>
                                                        <td>Num Doc</td>

                                                    <td>Monto</td>
                                                    </tr>
                                                </th>
                                                <tbody id="tabla_pagos"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>
                                        <!--<button type="button" class="btn btn-primary">Save changes</button>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('mijava')
    <script>
        function modal_pagos(e){
            // MAGIA: atrapo collection desde blade que viene del bakend
            var tempArray = <?php echo json_encode($facturas); ?>;
            var fecha1= tempArray[e.id].pagos[[0]].FechaPago;
            var FechaPago=new Date(fecha1).toLocaleDateString();//doy vuelta las fecha pago
            var fecha2=tempArray[e.id].FechaFacturacion;
            var FechaFacturacion=new Date(fecha2).toLocaleDateString();//doy vuelta las fecha fact

            /*
            console.log("1) "+  new Date().toDateString());
            console.log("2) "+  new Date().toISOString());
            console.log("3) "+  new Date().toJSON());
            console.log("4) "+  new Date().toLocaleDateString());
            console.log("4) "+  new Date(fecha1).toLocaleDateString());
            console.log("5) "+  new Date().toLocaleString());
            console.log("6) "+  new Date().toLocaleTimeString());
            console.log("7) "+  new Date().toString());
            console.log("8) "+  new Date().toISOString().slice(0,10));
            */
            $("#tabla_pagos").empty();
            $("#tabla_pagos").append('<tr><td>'+tempArray[e.id].pagos[[0]].Id+'</td><td>'+FechaPago+'</td><td>'+FechaFacturacion+'</td><td>'+tempArray[e.id].NumeroDocumento+'</td><td>'+new Intl.NumberFormat("de-DE").format(tempArray[e.id].pagos[[0]].Monto)+'</td></tr>')
            $("#lbl_cliente").html('CLIENTE '+tempArray[e.id].cliente.nombre)
            // console.log ('chauuu '+tempArray[e.id].pagos[[e.id]].User);

        }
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

                    {extend: 'excel', title: 'Notas de Venta de Teledata'},
                    {extend: 'pdf', title: 'Notas de Venta de Teledata'},


                ],


            });

            var tot_neto = 0;
            var tot_tot = 0;
            var tot_pago = 0;
            var tot_saldo = 0;

            $('#dataTables-example').DataTable().rows().data().each(function (el, index) {
                //Asumiendo que es la columna 5 de cada fila la que quieres agregar a la sumatoria
                var dato = el[4].replace('<small>', '');
                var dato2 = dato.replace('</small>', '');
                var num = dato2.replace('.', '');
                tot_neto += parseInt(num);

                var dato3 = el[5].replace('<small>', '');
                var dato4 = dato3.replace('</small>', '');
                var num2 = dato4.replace('.', '');
                tot_tot += parseInt(num2);

                dato = el[6].replace('<small>', '');
                dato2 = dato.replace('</small>', '');
                var datoo = dato2.replace('<a href="#" title="Ver Pagos" onclick="modal_pagos()" id="148"> <i class="fa fa-eye"></i> ', '');
                var datooo = datoo.replace('</a>', '')
                num = datooo.replace('.', '');
                //console.log('jajaja: ' + num);
                tot_pago += parseInt(num);

                dato = el[7].replace('<small>', '');
                dato2 = dato.replace('</small>', '');
                num = dato2.replace('.', '');
                tot_saldo += parseInt(num);

            });
            /*console.log("holaa: "+tot_tot);
             $('#tot_neto').html(tot_neto);
             $('#tot_tot').html(tot_tot);
             $('#tot_pago').html(tot_pago);
             $('#tot_saldo').html(tot_saldo);*/

        })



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

        function emitir_nd(id){

            var rvid=id;

            swal({
                    title: "¿Emitir Nota Débito?",
                    text: "Se hará un documento en SII",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#5cb85c",
                    confirmButtonText: "Sí, Emitir ND!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //alert(rvid);
                        //console.log('holaa: '+ (dis.name));
                       /* $.get("/facturacion/eliminar_nv/"+rvid+"", function (response) {
                            // console.log(response.success)
                            if (response.Success===true){
                                swal("Eliminado!", "se ha borrado el el registro.", "success");
                                window.location.href="{{ url('') }}";

                            }
                            else{
                                swal("Error!", "No se ha podiro eliminar el registro.", "error");
                            }


                        });*/


                    } else {
                        swal("Cancelado", "Se conserva estado de nota de venta", "error");
                    }
                });

        }



    </script>
@endsection