@extends('layouts.app')
@section('title')
    Entrega Equipos
@endsection
@section('content')
    <?php
    use Carbon\Carbon;
    //$carbon = new \Carbon\Carbon();
    ?>
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Entrega de Equipos</h2>
            <!--<ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Inventarios</a>
                </li>
                <li class="active">
                    <strong>Entrega de Equipos</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">

            </div>
        </div>-->
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="col-lg-6">
                        <form class="form-horizontal" name="frmTraslado" id="frmTraslado" method="post">
                            {{csrf_field()}}
                            <div class="ibox-content">

                                    <div class="row">

                                                <div class="form-group">
                                                    <label class="form-actions">Bodega Origen</label>
                                                    <select class="form-control" name="bodega_origen" id="bodega_origen" onchange="carga_stock(this)">
                                                        @foreach($bodega_origen as $bodega1)
                                                        <option value="{{$bodega1->id}}">{{$bodega1->nombre}}</option>
                                                        @endforeach

                                                    </select>
                                                </div>
                                    </div>
                                    <div class="row">
                                                <div class="form-group">
                                                    <label class="form-actions">Bodega Destino</label>
                                                    <select class="form-control" name="bodega_destino" id="bodega_destino">
                                                        @foreach($bodega_destino as $bodega2)
                                                            <option value="{{$bodega2->id}}">{{$bodega2->nombre}}</option>
                                                        @endforeach

                                                    </select>
                                                </div>
                                    </div>
                                    <div class="row">
                                                <div class="form-group">

                                                    <label class="form-actions">Equipos para Entrega: </label>
                                                    @if($existencias != 'No hay Productos en esta bodega')
                                                        <form name="frmEntrega" id="frmEntrega" method="post" class="">
                                                            <div class="col-lg-12 table-responsive">

                                                                <table class=" table table-stripped  table-bordered " >
                                                                <thead>
                                                                <tr>

                                                                    <th data-toggle="true">Elije</th>
                                                                    <th>Codigo</th>
                                                                    <th>MAC-Serie</th>
                                                                    <th>Descripción</th>

                                                                    <!--<th data-hide="all"></th>-->
                                                                </tr>
                                                                </thead>
                                                                <tbody id="tabla_detalle">
                                                                <?php
                                                                $total_detalle=0;
                                                                $contador=0;
                                                                ?>

                                                                    @foreach($existencias as $detalle)
                                                                        <?php
                                                                        $mac_serie=  $detalle->mac_serie;
                                                                        $mac_serie_con_formato="";
                                                                        for($i=0;$i<strlen($mac_serie);$i++){
                                                                            $mac_serie_con_formato=$mac_serie_con_formato."".$mac_serie[$i];
                                                                            if (($i%2!=0)&&($i!=(strlen($mac_serie)-1))){
                                                                                //$detalle->mac_serie[$i];
                                                                                $mac_serie_con_formato=$mac_serie_con_formato.':';
                                                                                // la condicion x!=(mac_serie.length-1 es para que no dibuje los dos puntitos al final de la cadena.
                                                                            }
                                                                        }

                                                                        ?>
                                                                        <tr>

                                                                            <!--
                                                                            @if($detalle->producto->unico == 0)
                                                                                <td  > <span  class="badge badge-primary">{{$detalle->cantidad}}</span></td>
                                                                            @else
                                                                                <td ><span  class="badge badge-success"> {{$detalle->cantidad}}</span></td>
                                                                            @endif
                                                                             -->
                                                                            <td ><input type="checkbox" class="js-switch_3" name="check<?php echo $contador; ?>" id="check<?php echo $contador; ?>" value="{{$detalle->id}}-{{$detalle->producto_id}}-{{$detalle->mac_serie}}"> </td>
                                                                            <td>{{$detalle->producto->codigo_barra}}</td>
                                                                            <td><small>{{$mac_serie_con_formato}}</small></td>
                                                                            <td> <small>{{$detalle->producto->tipo_producto->nombre}} {{$detalle->producto->marca->nombre}} {{$detalle->producto->modelo->nombre}}</small></td>


                                                                        </tr>
                                                                    <?php $contador=$contador+1; ?>
                                                                    @endforeach

                                                                </tbody>
                                                                <tfoot>
                                                                <tr>
                                                                    <td colspan="5">
                                                                        <ul class="pagination pull-right"></ul>
                                                                    </td>
                                                                </tr>
                                                                </tfoot>
                                                            </table>
                                                                <div class="form-group">
                                                                    <button class="ladda-button btn btn-primary" data-style="expand-right" name="btn_entregar" id="btn_entregar" >Entregar</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                </div>

                                                    @endif

                                                </div>
                                    </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
 @endsection
@section('mijava')
    <script>

        //var elem_3 = document.querySelector('.js-switch_3');
        //var switchery_3 = new Switchery(elem_3, { color: '#1AB394' });

        var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch_3'));

        elems.forEach(function(html) {
            var switchery = new Switchery(html, { color: '#7c8bc7', jackColor: '#1ab394', size:'small' });
        });

        $(document).ready(function (){

            var l = $( '.ladda-button' ).ladda();

            l.click(function(){

                // Start loading
                l.ladda( 'start' );
               // alert('');
                // Timeout example
                // Do something in backend and then stop ladda
                setTimeout(function(){
                    l.ladda('stop');
                },12000)


            });

        });

        function carga_stock(e) {
            var principal=$('option:selected', e).attr('value');
            // alert(principal);


            $.ajax({

                url: '/inventarios/carga_stock/'+principal,
                type: "GET",
                dataType: "JSON",
                //data:  new FormData(this),
                processData: false,
                contentType: false,

                success: function (data) {
                    //console.log(data.msg)
                    if (data.Success===true){
                        $('#tabla_detalle').empty();
                        var i;
                        for (i=0;i<=data.coleccion.length-1; i++)
                        {
                            var mac_serie=data.coleccion[i].mac_serie;
                            var mac_serie_con_formato="";

                            for(var x=0; x<mac_serie.length; x++  )
                            {
                                mac_serie_con_formato=mac_serie_con_formato+ mac_serie[x];
                                if ((x%2!=0)&&(x!=(mac_serie.length-1))){
                                    mac_serie[x]
                                    mac_serie_con_formato=mac_serie_con_formato+':';
                                    // la condicion x!=(mac_serie.length-1 es para que no dibuje los dos puntitos al final de la cadena.
                                }
                            }

                            $("#tabla_detalle").append("<tr><td><input type='checkbox' class='js-switch_3' name='check"+i+"' id='check"+i+"'  value='"+data.coleccion[i].id+"-"+data.coleccion[i].producto_id+"-"+data.coleccion[i].mac_serie+"' ></td>" +
                                "<td>" + data.coleccion[i].producto.codigo_barra + "</td>" +
                                "<td>"+mac_serie_con_formato +"</td><td><small>" + data.coleccion[i].producto.tipo_producto.nombre + " " + data.coleccion[i].producto.marca.nombre + " " + data.coleccion[i].producto.modelo.nombre + "</small></td></tr>")

                        }

                        var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch_3'));

                        elems.forEach(function(html) {
                            var switchery = new Switchery(html, { color: '#7c8bc7', jackColor: '#1ab394', size:'small' });
                        });

                        $('#btn_entregar').attr("disabled", false);


                    }
                    else{
                        $('#tabla_detalle').empty();
                        $('#tabla_detalle').html("<h5 class='text-danger'>"+data.coleccion+"</h5>");
                        $('#btn_entregar').attr("disabled", true);

                    }


                },
                error: function (data) {
                    console.log(data)
                    swal("Ups!", "Hubo problema lógico con base de datos!", "error");
                    swal(7
                    )
                }
            })
        }


    </script>
 @endsection