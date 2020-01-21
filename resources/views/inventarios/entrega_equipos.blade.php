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
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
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
        </div>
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
        function carga_stock(e) {
            var principal=$('option:selected', e).attr('value');
             alert(principal);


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


                    }
                    else{

                        swal("Ups!", "Hubo problema lógico con base de datos "  + data.coleccion, "error");
                    }


                },
                error: function (data) {
                    console.log(data)
                    swal("Ups!", "Hubo problema lógico con base de datos!", "error");

                }
            })
        }
    </script>
 @endsection