@extends('layouts.app')
@section('title')
    Stock Inicial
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
                    <a>Inventarios</a>
                </li>
                <li class="active">
                    <strong>Stock Inicial</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">

            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="col-lg-6">
                        <form class="form-horizontal" name="frmInicial" id="frmInicial" method="post">
                            {{csrf_field()}}
                            <div class="ibox-content">

                                <div class="row">

                                    <div class="form-group">
                                        <label class="form-actions">Seleccione Bodega</label>
                                        <select class="form-control" name="bodega" id="bodega" >
                                            @foreach($bodegas as $bodega)
                                                <option value="{{$bodega->id}}">{{$bodega->nombre}}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-actions">Ingrese Codigo Producto</label>
                                        <input type="text" name="codigo_producto" id="codigo_producto" class="form-control" value="{{old('codigo')}}" onblur="busca_producto(this.value)">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-actions">Ingrese Cantidad</label>
                                        <input type="number" name="cantidad" id="cantidad" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-actions">Estado</label>
                                        <select class="form-control" name="estado" id="estado" >
                                            <option value="0">Reserva</option>
                                            <option value="1">En Uso</option>
                                        </select>
                                    </div>


                                </div>

                                <div class="row">
                                    <div class="col-lg-6 pull-left" >
                                        <span id="codigo_error"></span>
                                        <input type="hidden" id="id_producto" name="id_producto" value="">
                                        <input type="hidden" id="producto_unico" name="producto_unico" value="">
                                    </div>
                                    <div class="form-group">
                                        <button  class="btn btn-primary pull-right" id="btn_agregar" name="btn_agregar" type="submit"  >
                                            <i class="fa fa-shopping-cart"></i>  Agregar</button>
                                    </div>
                                </div>


                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>

        <div class="row">
            <div class="col-lg-10">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5><i class="fa fa-list"></i>  Detalle de la Carga <small class="m-l-sm"></small></h5>

                    </div>
                    <div class="ibox" id="rv_panel2">
                        <div class="ibox-content">
                            <div class="sk-spinner sk-spinner-double-bounce">
                                <div class="sk-double-bounce1"></div>
                                <div class="sk-double-bounce2"></div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 table-responsive">

                                    <table class="footable table table-stripped  table-bordered " id="tabla_detalle">
                                        <thead>
                                        <tr>

                                            <th data-toggle="true">Cantidad</th>
                                            <th>Codigo</th>
                                            <th>Descripción</th>
                                            <th>Accion</th>
                                            <th data-hide="all"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $total_detalle=0;
                                        ?>
                                        @if($detalles != 'No hay Registros')
                                            @foreach($detalles as $detalle)
                                                <tr>


                                                    @if($detalle->producto->unico == 0)
                                                        <td  > <span  class="badge badge-primary">{{$detalle->cantidad}}</span></td>
                                                    @else
                                                        <td > {{$detalle->cantidad}}</td>
                                                    @endif

                                                    <td>{{$detalle->producto->codigo_barra}}</td>
                                                    <td> <small>{{$detalle->producto->tipo_producto->nombre}} {{$detalle->producto->marca->nombre}} {{$detalle->producto->modelo->nombre}}</small></td>


                                                    <td> <a class="del" id="{{$detalle->id}}"   href="#" ><i class=" text-danger fa fa-trash" title="Eliminar Registro "></i></a> </td>

                                                    @if($detalle->producto->unico == 0)
                                                        <td>
                                                            <table class="table table-bordered">

                                                                @foreach($detalle->detalle_mac as $detallemac)
                                                                    <tr>
                                                                        <td><small>Serie/MAC:</small></td> <td><small>{{$detallemac->mac}}</small></td>
                                                                    </tr>
                                                                @endforeach

                                                            </table>
                                                        </td>

                                                    @endif

                                                </tr>

                                            @endforeach
                                        @endif
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td colspan="5">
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
        </div>
    </div>
    <!-- *****************************HASTA ACA EL DETALLE **********************************************-->
        <div class="modal inmodal" id="myModal2" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content animated bounceInRight">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                        <h4 class="modal-title">Producto Múltiple</h4>
                        <small class="font-bold">Agrega las MAC o Nro de serie de cada producto.</small>
                    </div>
                    <form id="formMac" role="form" class="form-horizontal" method="post" action="{{ url('stock_inicial_mac_guardar') }}">
                        {{csrf_field()}}
                        <div class="modal-body">

                            <div id="bodymac" class="">

                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" id="btn_cerrar_modal" class="btn btn-white" data-dismiss="modal">Cerrar</button>
                            <button type="submit" name="btn_mac" id="btn_mac" class="ladda-button ladda-button-demo btn btn-primary" data-style="zoom-in" value="guardar"><i class="fa fa-save"></i> Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("mijava")
    <script>
        $(document).ready(function() {

            $('.footable').footable();
            $('.footable2').footable();

        });

        function busca_producto(codigo){
            //alert('hola '+codigo);
            $.get("/inventarios/compras_detalle_busca_producto/"+codigo+"", function (response) {

                if (response.nomatch === undefined){
                    //console.log(response.nomatch);
                    $('#codigo_error').html('<div class="text text-success">'+response.coleccion.tipo_producto.nombre+' '+response.coleccion.marca.nombre+' '+response.coleccion.modelo.nombre+'</div>');
                    $('#id_producto').val(response.coleccion.id)
                    $('#producto_unico').val(response.coleccion.unico)
                    $('#btn_agregar').attr("disabled", false)
                    return false;
                }
                else {
                    alert(response.nomatch)
                    $('#codigo_error').html('<div class="text text-danger">'+response.nomatch+'</div>');
                    $('#btn_agregar').attr("disabled", true)
                    return false;
                }

                // $(dis).closest('tr').remove();
            });

        }
        $('#frmInicial').on('submit', function (e) {
            e.preventDefault(e);
            //alert('envio');
            if ($('#codigo_producto').val() === "") {
                swal("COMETISTE UN ERROR", "Debes digitar un codigo de producto válido ", "error");
            }
            else {


                if (($('#cantidad').val() === '') ||($('#cantidad').val() < 1))
                    swal("COMETISTE UN ERROR", "NO se puede agregar este ítem porque la cantidad es incorrecta! ", "error");
                else {
                    if ($('#producto_unico').val() === '0') {
                        // alert('Prodcuto con MAC'+ $('#cantidad').val())
                        var html, i;
                        for (i = 0; i < $('#cantidad').val(); i++) {
                            //alert(i);
                            if (i === 0) {
                                html = '<div class="form-group">';
                                html = html + '<div class="col-lg-2">MAC ' + (parseInt(i) + 1) + '</div><div class="col-lg-10"> <input type="text" name="MAC' + i + '" id="MAC' + i + '" value="" class="form-control" required ></div>';
                                html = html + '</div>';
                            }
                            else {
                                html = html + '<div class="form-group">';
                                html = html + '<div class="col-lg-2">MAC ' + (parseInt(i) + 1) + '</div><div class="col-lg-10"> <input type="text" name="MAC' + i + '"  id="MAC' + i + '" value="" class="form-control" required ></div>';
                                html = html + '</div>';
                            }
                        }

                        html = html + '<input type="hidden" name="producto_id" id="producto_id" value="' + $('#id_producto').val() + '"   >';
                        html = html + '<input type="hidden" name="bodega_id" id="bodega_id" value="' + $('#bodega').val() + '"   >';
                        html = html + '<input type="hidden" name="cantidad" id="cantidad" value="' + $('#cantidad').val() + '"   >';


                        $('#bodymac').html(html);
                        $('#myModal2').modal('show');

                        $('#btn_agregar').attr("disabled", true);
                        $('#codigo_producto').val('');
                        $('#cantidad').val('');


                        $('#formMac').validate({
                            rules: {}
                        });
                    }
                    else {

                        $('#btn_agregar').attr("disabled", true);
                        $.ajax({

                            url: '/inventarios/stock_inicial/guardar',
                            type: "POST",
                            dataType: "JSON",
                            data: new FormData(this),
                            processData: false,
                            contentType: false,
                            //dataType: 'json',
                            success: function (data) {

                                $("#tabla_detalle").append("<tr><td>" + data.coleccion.cantidad + "</td><td>" + data.coleccion.producto.codigo_barra + "</td><td><small>" + data.coleccion.producto.tipo_producto.nombre + " " + data.coleccion.producto.marca.nombre + " " + data.coleccion.producto.modelo.nombre + "</small></td>" +
                                     "<td> <a class='del'  id=" + data.coleccion.id + " href='#' onclick='delete_item(this)' ><i class='text-danger fa fa-trash' title='Eliminar Registro'></i></a> </td></td></tr>")


                                $('#btn_agregar').attr("disabled", true);
                                $('#codigo_producto').val('');
                                $('#cantidad').val('');

                                $('#btn_agregar').attr("disabled", false);
                            },
                            error: function (data) {
                                console.log(data)
                                $('#codigo_error').html('<div class="text text-danger"> ' + data.responseJSON.errors.codigo_producto + ' ' + data.responseJSON.errors.cantidad +  '</div>');
                                $('#btn_agregar').attr("disabled", false);
                                //swal("ERROR", data.responseJSON.errors.codigo, "error");
                            }

                        })
                    }
                } //else valida codigo
            } //else valida cantidad
        })


        function delete_item(dis)
        {

            //alert(nuevo_total);
            swal({
                    title: "Estas seguro de eliminar?",
                    text: "no podrás recuperar este registro en el futuro!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Sí, Eliminar no mas!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {

                    if (isConfirm) {
                        /*console.log('holaa: '+ (dis.name)); */
                        //$.get("/compras_detalle_eliminar/"+dis.id+"", function  (response) {
                        $.get("/stock_inicial_eliminar/"+dis.id+"", function  (response) {
                                exito=response.Success;
                            });



                        swal("Eliminado!", "Este registro ha sido eliminado.", "success");
                        $(dis).closest('tr').remove();

                    } else {
                        swal("Cancelado", "Este registro aun sigue vigente :)", "error");
                    }
                });


        }
        $(function(data) {

            var l = $('.ladda-button-demo').ladda();
            //Boton con spinner submit de las MAC

            l.click(function () {
                // Start loading
                $('#btn_cerrar_modal').attr("disabled", true);
                $('#formMac').submit();
                l.ladda('start');
                console.log(data.coleccion_detalle);

            });
        })

    </script>
    @endsection