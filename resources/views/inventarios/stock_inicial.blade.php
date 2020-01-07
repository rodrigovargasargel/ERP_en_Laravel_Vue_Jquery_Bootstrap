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
                        <form class="form-horizontal" name="frmTraslado" id="frmTraslado" method="post">
                            {{csrf_field()}}
                            <div class="ibox-content">

                                <div class="row">

                                    <div class="form-group">
                                        <label class="form-actions">Seleccione Bodega</label>
                                        <select class="form-control" name="bodega_origen" id="bodega_origen" >
                                            @foreach($bodegas as $bodega)
                                                <option value="{{$bodega->id}}">{{$bodega->nombre}}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-actions">Ingrese Codigo Producto</label>
                                        <input type="text" name="codigo_producto" id="codigo_producto" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-actions">Ingrese Cantidad</label>
                                        <input type="text" name="cantidad" id="cantidad" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <input type="button" name="cantidad" id="cantidad" class="form-control">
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