@extends('layouts.app')
@section('title')
    Compras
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
                    <strong>Existencias</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">

        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-sm-8">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Listado de Existencias</h5>

                    </div>
                    <div class="ibox-content">


                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>

                                    <th>Código Producto</th>
                                    <th>Descripción Producto</th>
                                    <th>Bodega</th>
                                    <th>Stock</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($consulta as $compra)
                                    <tr>

                                        <td>
                                            <small>{{$compra->producto->codigo_barra}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->producto->tipo_producto->nombre}} {{$compra->producto->marca->nombre}} {{$compra->producto->modelo->nombre}}</small>
                                        </td>
                                        <td>
                                            <small>{{$compra->bodega->nombre}}</small>
                                        </td>
                                        <td>
                                            @if($compra->producto->unico==0)
                                                <a data-toggle="modal" data-target="#myModal"  data-id="{{$compra->producto->id}}" bodega-id="{{$compra->bodega->id}}" class="open-Modal"> <span class="label label-default"> {{$compra->total}}   <i class="fa fa-list-ul"></i></span></a>
                                            @else
                                                <a class="rv_movimiento" id="{{$compra->producto->marca->nombre}} {{$compra->producto->modelo->nombre}}" name="ver_movimiento"   href="#"   data-id="{{$compra->producto->id}}" bodega-id="{{$compra->bodega->id}}" class="open-Modal"> <small>{{$compra->total}}</small></a>
                                            @endif
                                        </td>


                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
                    <!--  modal -->
                    <div class="modal inmodal" id="myModal" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content animated bounceInRight">
                                <div class="ibox" id="rv_panel">
                                    <div class="ibox-content">
                                        <div class="sk-spinner sk-spinner-double-bounce">
                                            <div class="sk-double-bounce1"></div>
                                            <div class="sk-double-bounce2"></div>
                                        </div>
                                                <div class="modal-body">

                                                    <div class="table-responsive" id="mac">

                                                    </div>
                                                </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-white" data-dismiss="modal">Close</button>

                                </div>
                            </div>
                        </div>
                    </div>


            </div>

            <!-- movimiento historico -->
            <div class="col-sm-4">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5 id="titulo_movimiento" >Movimientos Históricos</h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <!--<a class="dropdown-toggle" data-toggle="dropdown" href="#">
                               <i class="fa fa-wrench"></i>
                           </a>
                              <ul class="dropdown-menu dropdown-user">
                                   <li><a href="#">Config option 1</a>
                                   </li>
                                   <li><a href="#">Config option 2</a>
                                   </li>
                               </ul>
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>-->
                        </div>
                    </div>

                    <div class="ibox-content">
                        <div class="tab-content">
                            <div id="contact-1" class="tab-pane active">
                                <div class="row m-b-lg">
                                    <div class="col-lg-8 text-center">

                                        <div class="m-b-sm pull-left">
                                            <img alt="image" class="img-container" src="../storage/{{$consulta[0]->producto->path}}"
                                                 style="width: 130px; padding-top: 0px">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">

                                        <button type="button" class="btn btn-primary btn-sm btn-block"><i
                                                    class="fa fa-exchange"></i> Traslado
                                        </button>
                                        <hr>
                                        <button type="button" class="btn btn-primary btn-sm btn-block"><i
                                                    class="fa fa-wrench"></i> Ajuste Stock
                                        </button>
                                    </div>
                                </div>
                                <div class="full-height-scroll" >
                                    <div id="client-details" >

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- hasta aca el movimiento hisorico -->

        </div>
    </div>
@endsection
@section('mijava')
    <script>
        //CARGAR HISTORIAL MOVIMIENTOS
        $('.rv_movimiento').click(function () {

            var dis=this;
            var producto_id = $(this).data('id');
            var bodega_id=$(this).attr('bodega-id');
            //console.log('hola'+dis.id);
            $('#titulo_movimiento').html(dis.id);

            $.ajax({

                url: '/inventarios/get_movimientos/'+producto_id+'/'+bodega_id,
                type: "GET",
                dataType: "JSON",
                // data:  new FormData(this),
                processData: false,
                contentType: false,
                //dataType: 'json',
                success: function (data) {


                    console.log(data.mac.length);
                    var rv_html="";
                    for (var i=0; i<data.mac.length; i++){
                        var badge="";
                        if (data.mac[i].e_s === 'e')
                            badge="<span class='badge badge-primary pull-left'><i class='fa fa-sign-in'></i> Entrada</span>";
                        else
                            badge="<span class='badge badge-danger pull-left'><i class='fa fa-sign-out'></i> Salida</span>";
                        if (i===0) {
                            rv_html = '<strong>Movimiento Histórico</strong><ul class="list-group-item"><li class="list-group-item fist-item">'+badge+ '  <span class="pull-right">'+ data.mac[i].fecha+  ' </span> ' +data.mac[i].cantidad+ ' Unid. ' +data.mac[i].tipo_movimiento+ '</li>';
                        }

                        else {
                            rv_html = rv_html + ' <li class="list-group-item">'+badge+ '  <span class="pull-right ">'+data.mac[i].fecha+' </span>'  +data.mac[i].cantidad+' Unid. ' +data.mac[i].tipo_movimiento+ '</li>';
                        }


                    }
                    rv_html=rv_html + '</ul>';

                    $('#client-details').html(rv_html);

                },
                error: function (data) {
                    //alert('fail '+data);
                    console.log(data)
                    swal("Ups!", "Un problema lógico con base de datos NO se  ha podido cargar las MAC!", "error");



                }

            })
        });

        //DATATABLE DEL FRONT
        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Stock Productos e Insumos  de Teledata'},
                    {extend: 'pdf', title: 'Stock Productos e Insumos de Teledata'},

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



        // abrir modal para ver mac
        $(document).on("click", ".open-Modal", function () {
            $('#rv_panel').children('.ibox-content').toggleClass('sk-loading');
            var producto_id = $(this).data('id');
            var bodega_id=$(this).attr('bodega-id');
            //console.log('bidega: '+bodega);
            var html='hola';


            $.ajax({

                url: '/inventarios/get_mac/'+producto_id+'/'+bodega_id,
                type: "GET",
                dataType: "JSON",
                // data:  new FormData(this),
                processData: false,
                contentType: false,
                //dataType: 'json',
                success: function (data) {
                    //alert('exito '+data);
                    //swal("OK!", "Datos Almacenados exitosamente!", "success");
                    $('#rv_panel').children('.ibox-content').toggleClass('sk-loading');
                    //console.log(data.mac.length);
                    var rv_html="";
                    for (var i=0; i<data.mac.length; i++){
                        if (i===0)
                            rv_html='  <strong>MAC disponibles</strong><ul class="list-group clear-list"><li class="list-group-item fist-item"><span>'+parseInt(i+1)+' </span>) '+data.mac[i].mac_serie+'</li>';
                        else
                            rv_html=rv_html + ' <ul class="list-group clear-list"><li class="list-group-item"><span>'+parseInt(i+1)+ '</span>) '+data.mac[i].mac_serie+'</li>';

                    }

                    $('#mac').html(rv_html);


                },
                error: function (data) {
                    //alert('fail '+data);
                    console.log(data)
                    swal("Ups!", "Un problema lógico con base de datos NO se  ha podido cargar las MAC!", "error");
                    $('#rv_panel').children('.ibox-content').toggleClass('sk-loading');


                }

            })

        });

    </script>
@endsection
