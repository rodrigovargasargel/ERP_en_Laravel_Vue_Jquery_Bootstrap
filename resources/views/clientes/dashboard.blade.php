@extends('layouts.app')

@section('content')
<?php

?>
        <!DOCTYPE html>
<html>
<head>
    <style>
        /* Set the size of the div element that contains the map */
        #map {
            height: 400px;  /* The height is 400 pixels */
            width: 100%;  /* The width is the width of the web page */
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card-header"></div>

            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif


            </div>



        </div>
    </div>
</div>
<h3><img src="{!! asset('img/logo_ico.png') !!}">  DASHBOARD CLIENTES - {{@Auth::user()->nombre}}</h3>

<hr>

<div class="row">
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">Historico</span>
                <h5>Clientes Activos</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$activos}}</h1>
                <!--<div class="stat-percent font-bold text-success">% <i class="fa fa-bolt"></i></div>-->
                <small>Clientes Activos</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">2021</span>
                <h5>Clientes Nuevos</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$nuevos}}</h1>
                <!--<div class="stat-percent font-bold text-navy">% <i class="fa fa-level-up"></i></div>-->
                <small>Clientes nuevos 2021</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">Historico</span>
                <h5>Clientes Corte Comercial</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$corte}}</h1>
               <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
                <small>Clientes con corte comercial</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">Historico</span>
                <h5>Clientes Termino de Contrato</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$termino}}</h1>
                <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
                <small>Clientes con Término de Contrato</small>
            </div>
        </div>
    </div>

</div>
<!--The div element for the map -->
<div id="map"></div>


<script>

</script>

</body>
</html>
@endsection
