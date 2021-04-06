
@extends('layouts.app')

@section('content')
        <?php
        $porc_activo=($servicios->count()/$tservicios)*100;
        $porc_nuevos=($servicios_nuevos->count()/$servicios->count())*100;
        $porc_cc=($servicios_corte->count()/$servicios->count())*100;
        $porc_fin=($servicios_fin->count()/$servicios->count())*100;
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
<h3><img src="{!! asset('img/logo_ico.png') !!}">  DASHBOARD - {{@Auth::user()->nombre}}</h3> <h4 class="text-success"></h4>
<div class="row">
    <div class="col-md-12">
        <div class="ibox float-e-margins collapsed">
            <div class="ibox-title">
                <h5><b> @php echo count($pendientes); @endphp Servicios pendientes de Activación: </b></h5>
                <div class="ibox-tools">
                    <a class="collapse-link">
                        <i class="fa fa-chevron-up"></i>
                    </a>
                   <!-- <a class="close-link">
                        <i class="fa fa-times"></i>
                    </a>-->
                </div>
            </div>
            <div class="ibox-content" >
                <ul>
                    @php $hoy = date('Y-m-d'); @endphp
                    @foreach ($pendientes as $row)
                        @if ( $row->FechaComprometidaInstalacion < $hoy )
                            <li class="text-danger"> Fecha Comprometida : {{ $row->FechaComprometidaInstalacion }} - {{ $row->cliente?$row->cliente->nombre:''}} {{ $row->Codigo }}
                        @elseif ( $row->FechaComprometidaInstalacion == $hoy )
                            <li class="text-warning"> Fecha Comprometida : {{ $row->FechaComprometidaInstalacion }} - {{ $row->cliente?$row->cliente->nombre:''}} {{ $row->Codigo }}
                        @else
                            <li class="text-success"> Fecha Comprometida : {{ $row->FechaComprometidaInstalacion }} - {{ $row->cliente?$row->cliente->nombre:''}} {{ $row->Codigo }}
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>


    </div>
</div>

<hr>
@if(@Auth::user()->area_id == 7)
<div class="row">
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">Total</span>
                <h5>Servicios Activos</h5>
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$servicios->count()}}</h1>
                <div class="stat-percent font-bold text-success">{{number_format($porc_activo,0,',','.')}}% <i class="fa fa-bolt"></i></div>
                <small>Total Activos</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Servicios Nuevos</h5>
                <li class="dropdown">
                    <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                        <span class="label label-info pull-right">2021</span>
                    </a>

                    <ul class="dropdown-menu dropdown-messages">
                        <li>
                            <div class="dropdown-messages-box ">
                                @foreach($servicios_nuevos as $nuevo)
                                    <div>
                                        <small class="pull-right">{{$nuevo->FechaInstalacion}}</small>
                                        <strong>-{{$nuevo->clientes?$nuevo->clientes->nombre:''}}</strong> <br>
                                        <small class="text-muted"></small>
                                    </div>
                                @endforeach
                            </div>
                        </li>

                    </ul>
                </li>

            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$servicios_nuevos->count()}}</h1>
                <div class="stat-percent font-bold text-navy">{{number_format($porc_nuevos,0,',','.')}}% <i class="fa fa-level-up"></i></div>
                <small>Servicios nuevos 2021</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">

                <h5>Servicios Corte Comercial</h5>
                <li class="dropdown">
                    <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                        <span class="label label-warning pull-right">2021</span>
                    </a>

                    <ul class="dropdown-menu dropdown-messages">
                        <li>
                            <div class="dropdown-messages-box ">
                                @foreach($servicios_corte as $cortecito)
                                    <div>
                                        <small class="pull-right">{{$cortecito->update_at}}</small>
                                        <strong>-{{$cortecito->clientes?$cortecito->clientes->nombre:''}}</strong> <br>
                                        <small class="text-muted"></small>
                                    </div>
                                @endforeach
                            </div>
                        </li>

                    </ul>
                </li>

            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$servicios_corte->count()}}</h1>
                <div class="stat-percent font-bold text-warning">{{number_format($porc_cc,0,',','.')}}% <i class="fa fa-level-down"></i></div>
                <small>Servicios con corte comercial</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Servicios Fin Contrato</h5>

                        <!-- *************** dropdown **********************-->
                <li class="dropdown">
                    <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                     <span class="label label-danger pull-right">2021</span>
                    </a>

                    <ul class="dropdown-menu dropdown-messages">
                        <li>
                            <div class="dropdown-messages-box ">
                                @foreach($servicios_fin as $fin)
                                <div>
                                    <small class="pull-right">{{$fin->FechaInicioDesactivacion}}</small>
                                    <strong>{{$fin->clientes?$fin->clientes->nombre:''}}</strong><br>
                                    <small class="text-muted"></small>
                                </div>
                                 @endforeach
                            </div>
                        </li>

                    </ul>
                </li>


            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$servicios_fin->count()}}</h1>
                <div class="stat-percent font-bold text-danger">{{number_format($porc_fin,0,',','.')}}% <i class="fa fa-level-down"></i></div>
                <small>Servicios con fin de contrato</small>
            </div>

        </div>
    </div>
</div>

    <div class="row">
        <div class="col-lg-3">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <span class="label label-success pull-right">Total</span>
                    <h5>Total Clientes Activos</h5>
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
                    <span class="label label-info pull-right">2021</span>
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
                    <span class="label label-warning pull-right">Total</span>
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
                    <span class="label label-danger pull-right">Total</span>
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
    <div class="row">
        <div class="col-md-12">
            <div class="ibox float-e-margins collapsed">
                <div class="ibox-title">
                    <h5><b>  <text class="text-info"> Lista de Clientes según promedio de días de pago </text> (click en la pestaña)</b></h5>
                    <div class="ibox-tools">
                        <a class="collapse-link">
                            <i class="fa fa-chevron-up"></i>
                        </a>
                        <!-- <a class="close-link">
                             <i class="fa fa-times"></i>
                         </a>-->
                    </div>
                </div>
                <div class="ibox-content" >
                    <div class="col-lg-6">
                        <div class="table-responsive">
                            <?php
                            $rango1=0;
                            $rango2=0;
                            $rango3=0;
                            $rango4=0;
                            $rango5=0;
                            $rango6=0;
                            $rango7=0;
                            $rango8=0;
                            $rango9=0;
                            $rango10=0;
                            $rango11=0;
                            $rango12=0;
                            $rango13=0;
                            $rango_columna="";
                            ?>
                            <table class="table table-striped table-bordered table-hover" >
                                <thead>
                                <th></th>
                                <th>Nombre Cliente</th>
                                <th>Promedio de días que tarda en pagar </th>
                                <th>Rango Dias al que pertenece</th>
                                </thead>

                                <tbody>
                                @foreach($promedios as $index=>$promedio)

                                    <?php
                                    if (($promedio->diferencias >=0 ) && ($promedio->diferencias <=5)){
                                        $rango1=$rango1+1;
                                        $rango_columna= "1 - 5";
                                    }
                                    if (($promedio->diferencias >=6 ) && ($promedio->diferencias <=10)){
                                        $rango2=$rango2+1;
                                        $rango_columna= "6 - 10";
                                    }
                                    if (($promedio->diferencias >=11 ) && ($promedio->diferencias <=15)){
                                        $rango3=$rango3+1;
                                        $rango_columna= "11 - 15";
                                    }
                                    if (($promedio->diferencias >=16 ) && ($promedio->diferencias <=20)){
                                        $rango4=$rango4+1;
                                        $rango_columna= "16 - 20";
                                    }
                                    if (($promedio->diferencias >=21 ) && ($promedio->diferencias <=25)){
                                        $rango5=$rango5+1;
                                        $rango_columna= "21 - 25";
                                    }
                                    if (($promedio->diferencias >=26 ) && ($promedio->diferencias <=30)){
                                        $rango6=$rango6+1;
                                        $rango_columna= "26 - 30";
                                    }
                                    if (($promedio->diferencias >=31 ) && ($promedio->diferencias <=35)){
                                        $rango7=$rango7+1;
                                        $rango_columna= "31 - 35";
                                    }
                                    if (($promedio->diferencias >=36 ) && ($promedio->diferencias <=40)){
                                        $rango8=$rango8+1;
                                        $rango_columna= "36 - 40";
                                    }
                                    if (($promedio->diferencias >=41 ) && ($promedio->diferencias <=45)){
                                        $rango9=$rango9+1;
                                        $rango_columna= "41 - 45";
                                    }
                                    if (($promedio->diferencias >=46 ) && ($promedio->diferencias <=50)){
                                        $rango10=$rango10+1;
                                        $rango_columna= "46 - 50";
                                    }
                                    if (($promedio->diferencias >=51 ) && ($promedio->diferencias <=55)){
                                        $rango11=$rango11+1;
                                        $rango_columna= "51 - 55";
                                    }
                                    if (($promedio->diferencias >=56 ) && ($promedio->diferencias <=60)){
                                        $rango12=$rango12+1;
                                        $rango_columna= "56 - 60";
                                    }
                                    if ($promedio->diferencias >60 ) {
                                        $rango13=$rango13+1;
                                        $rango_columna= "60+";
                                    }

                                    ?>
                                    <tr>
                                        <td>{{$index+1}}</td>
                                        <td>{{$promedio->nombre}}</td>
                                        <td>{{round( $promedio->diferencias, 0, PHP_ROUND_HALF_UP)}}</td>
                                        <td>{{$rango_columna}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
<p></p>
<hr>
    <div class="row">

        <div class="ibox-content" >

            <div class="col-lg-6">
                <div class="ibox-tittle">
                    <span><h3>Tabla Distribución de clientes según rango de días que tardan en pagar</h3></span>
                </div>
                <div class="table-responsive">
                    <?php
                    $suma_rangos=$rango1+$rango2+$rango3+$rango4+$rango5+$rango6+$rango7+$rango8+$rango9+$rango10+$rango11+$rango12+$rango13;

                    ?>
                    <table class="table table-striped table-bordered table-hover" id="tblData22">
                        <thead>

                        <th>Rango Dias</th>
                        <th>% Clientes</th>
                        <th>Q Clientes </th>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1 - 5</td>
                            <td>{{number_format(($rango1/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango1}}</td>
                            <?php $prango1=number_format(($rango1/$suma_rangos)*100,0,',','.');
                            $nrango1="1 - 5";
                            ?>
                        </tr>
                        <tr>
                            <td>6 - 10</td>
                            <td>{{number_format(($rango2/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango2}}</td>
                            <?php $prango2=number_format(($rango2/$suma_rangos)*100,0,',','.');
                            $nrango2="6 - 10";
                            ?>
                        </tr>
                        <tr>
                            <td>11 - 15</td>
                            <td>{{number_format(($rango3/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango3}}</td>
                            <?php $prango3=number_format(($rango3/$suma_rangos)*100,0,',','.');
                            $nrango3="11 - 15";
                            ?>
                        </tr>
                        <tr>
                            <td>16 - 21</td>
                            <td>{{number_format(($rango4/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango4}}</td>
                            <?php $prango4=number_format(($rango4/$suma_rangos)*100,0,',','.');
                            $nrango4="15 - 20";
                            ?>
                        </tr>
                        <tr>
                            <td>22 - 25</td>
                            <td>{{number_format(($rango5/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango5}}</td>
                            <?php $prango5=number_format(($rango5/$suma_rangos)*100,0,',','.');
                            $nrango5="21 - 25";
                            ?>
                        </tr>
                        <tr>
                            <td>26 - 30</td>
                            <td>{{number_format(($rango6/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango6}}</td>
                            <?php $prango6=number_format(($rango6/$suma_rangos)*100,0,',','.');
                            $nrango6="26 - 30";
                            ?>
                        </tr>
                        <tr>
                            <td>31 - 35</td>
                            <td>{{number_format(($rango7/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango7}}</td>
                            <?php $prango7=number_format(($rango7/$suma_rangos)*100,0,',','.');
                            $nrango7="31 - 35";
                            ?>
                        </tr>
                        <tr>
                            <td>36 - 40</td>
                            <td>{{number_format(($rango8/$suma_rangos)*100,0,',','.')}}%</td>

                            <td>{{$rango8}}</td>
                            <?php $prango8=number_format(($rango8/$suma_rangos)*100,0,',','.');
                            $nrango8="36 - 40";
                            ?>
                        </tr>
                        <tr>
                            <td>41 - 45</td>
                            <td>{{number_format(($rango9/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango9}}</td>
                            <?php $prango9=number_format(($rango9/$suma_rangos)*100,0,',','.');
                            $nrango9="41 - 45";
                            ?>
                        </tr>
                        <tr>
                            <td>46 - 50</td>
                            <td>{{number_format(($rango10/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango10}}</td>
                            <?php $prango10=number_format(($rango10/$suma_rangos)*100,0,',','.');
                            $nrango10="46 - 50";
                            ?>
                        </tr>
                        <tr>
                            <td>51 - 55</td>
                            <td>{{number_format(($rango11/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango11}}</td>
                            <?php $prango11=number_format(($rango11/$suma_rangos)*100,0,',','.');
                            $nrango10="51 - 55";
                            ?>
                        </tr>
                        <tr>
                            <td>56 - 60</td>
                            <td>{{number_format(($rango12/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango12}}</td>
                            <?php $prango12=number_format(($rango12/$suma_rangos)*100,0,',','.');
                            $nrango10="56 - 60";
                            ?>
                        </tr>
                        <tr>
                            <td>60 +</td>
                            <td>{{number_format(($rango13/$suma_rangos)*100,0,',','.')}}%</td>
                            <td>{{$rango13}}</td>
                            <?php $prango13=number_format(($rango13/$suma_rangos)*100,0,',','.');
                            $nrango13="60 +";
                            ?>
                        </tr>
                        </tbody>
                    </table>

                </div>

            </div>
        </div>

            <div class="col-lg-6">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Histograma de distribución (%) según rango de días de pago</h5>
                    </div>
                    <div class="ibox-content">
                        <div>
                            <canvas id="barChart" height="140"></canvas>
                        </div>
                    </div>
                </div>
            </div>


    </div>
    <div class="row">




</div>
@else

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><i class="fa fa-ticket"></i> TICKETS   <span class="text-danger"> (Datos de prueba aún) </span></h5>
                <div class="pull-right">
                    <!--<div class="btn-group">
                        <button type="button" class="btn btn-xs btn-white active">Today</button>
                        <button type="button" class="btn btn-xs btn-white">Monthly</button>
                        <button type="button" class="btn btn-xs btn-white">Annual</button>
                    </div>-->
                </div>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="flot-chart">
                            <div class="flot-chart-content" id="flot-dashboard-chart"></div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <ul class="stat-list">
                            <li>
                                <h2 class="no-margins">862</h2>
                                <small>Total Tickets Ingresados</small>
                                <div class="stat-percent">100% <i class="fa fa-level-up text-navy"></i></div>
                                <div class="progress progress-mini">
                                    <div style="width: 48%;" class="progress-bar"></div>
                                </div>
                            </li>
                            <li>
                                <h2 class="no-margins ">172</h2>
                                <small>Tickets Abiertos</small>
                                <div class="stat-percent">20% <i class="fa fa-level-down text-navy"></i></div>
                                <div class="progress progress-mini">
                                    <div style="width: 60%;" class="progress-bar"></div>
                                </div>
                            </li>
                            <li>
                                <h2 class="no-margins ">663</h2>
                                <small>Tickets Cerrados</small>
                                <div class="stat-percent">80% <i class="fa fa-bolt text-navy"></i></div>
                                <div class="progress progress-mini">
                                    <div style="width: 22%;" class="progress-bar"></div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endif
<!--The div element for the map -->
<!--<div id="map"></div>-->


<script>
    // Initialize and add the map
    function initMap() {
        // The location of Uluru
        var uluru = {lat: -41.3214705, lng: -73.0138898};
        // The map, centered at Uluru
        var map = new google.maps.Map(
            document.getElementById('map'), {zoom: 12, center: uluru});
        // The marker, positioned at Uluru
        var marker = new google.maps.Marker({position: uluru, map: map});
    }






</script>
<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD7_zeAQWpASmr8DYdsCq1PsLxLr5Ig0_8&callback=initMap">
</script>
</body>
</html>
@endsection
@section('mijava')
    <script>
        $(document).ready(function () {

            //Flot Bar Chart
        @if(@Auth::user()->area_id == 7)

            var barData = {
                labels: ["1-5", "6-10", "11-15", "16-20", "21-25", "26-30", "31-35","36-40","41-45"],
                datasets: [
                    {
                        label: "Porcentajes",
                        backgroundColor: 'rgba(26,179,148,0.5)',
                        borderColor: "rgba(26,179,148,0.7)",
                        pointBackgroundColor: "rgba(26,179,148,1)",
                        pointBorderColor: "#fff",
                        data: [{{$prango1}}, {{$prango2}}, {{$prango3}}, {{$prango4}}, {{$prango5}}, {{$prango6}}, {{$prango7}},{{$prango8}},{{$prango9}}]
                    }

                    /*,
                    {
                        label: "Data 2",
                        backgroundColor: 'rgba(26,179,148,0.5)',
                        borderColor: "rgba(26,179,148,0.7)",
                        pointBackgroundColor: "rgba(26,179,148,1)",
                        pointBorderColor: "#fff",
                        data: [28, 48, 40, 19, 86, 27, 90]
                    }*/
                ]
            };

            var barOptions = {
                responsive: true
            };


            var ctx2 = document.getElementById("barChart").getContext("2d");
            new Chart(ctx2, {type: 'bar', data: barData, options:barOptions});

        @endif

            // tikets********************************************************

            var data2 = [
                [gd(2012, 3, 1), 7], [gd(2012, 3, 2), 6], [gd(2012, 3, 3), 4], [gd(2012, 3, 4), 8],
                [gd(2012, 3, 5), 9], [gd(2012, 3, 6), 7], [gd(2012, 3, 7), 5], [gd(2012, 3, 8), 4],
                [gd(2012, 3, 9), 7], [gd(2012, 3, 10), 8], [gd(2012, 3, 11), 9], [gd(2012, 3, 12), 6],
                [gd(2012, 3, 13), 4], [gd(2012, 3, 14), 5], [gd(2012, 3, 15), 11], [gd(2012, 3, 16), 8],
                [gd(2012, 3, 17), 8], [gd(2012, 3, 18), 11], [gd(2012, 3, 19), 11], [gd(2012, 3, 20), 6],
                [gd(2012, 3, 21), 6], [gd(2012, 3, 22), 8], [gd(2012, 3, 23), 11], [gd(2012, 3, 24), 13],
                [gd(2012, 3, 25), 7], [gd(2012, 3, 26), 9], [gd(2012, 3, 27), 9], [gd(2012, 3, 28), 8],
                [gd(2012, 3, 29), 5], [gd(2012, 3, 30), 8], [gd(2012, 3, 31), 25]
            ];

            var data3 = [
                [gd(2012, 3, 1), 8], [gd(2012, 3, 2), 5], [gd(2012, 3, 3), 6], [gd(2012, 3, 4), 7],
                [gd(2012, 3, 5), 5], [gd(2012, 3, 6), 4], [gd(2012, 3, 7), 8], [gd(2012, 3, 8), 5],
                [gd(2012, 3, 9), 4], [gd(2012, 3, 10), 8], [gd(2012, 3, 11), 6], [gd(2012, 3, 12), 7],
                [gd(2012, 3, 13), 5], [gd(2012, 3, 14), 6], [gd(2012, 3, 15), 7], [gd(2012, 3, 16), 7],
                [gd(2012, 3, 17), 3], [gd(2012, 3, 18), 8], [gd(2012, 3, 19), 8], [gd(2012, 3, 20), 8],
                [gd(2012, 3, 21), 9], [gd(2012, 3, 22), 4], [gd(2012, 3, 23), 9], [gd(2012, 3, 24), 5],
                [gd(2012, 3, 25), 7], [gd(2012, 3, 26), 6], [gd(2012, 3, 27), 8], [gd(2012, 3, 28), 9],
                [gd(2012, 3, 29), 9], [gd(2012, 3, 30), 5], [gd(2012, 3, 31), 9]
            ];


            var dataset = [
                {
                    label: "Tickets Gestionados ",
                    data: data3,
                    color: "#1ab394",
                    bars: {
                        show: true,
                        align: "center",
                        barWidth: 24 * 60 * 60 * 600,
                        lineWidth: 0
                    }

                }, {
                    label: "Tickets Creados",
                    data: data2,
                    yaxis: 2,
                    color: "#1C84C6",
                    lines: {
                        lineWidth: 1,
                        show: true,
                        fill: true,
                        fillColor: {
                            colors: [{
                                opacity: 0.2
                            }, {
                                opacity: 0.4
                            }]
                        }
                    },
                    splines: {
                        show: false,
                        tension: 0.6,
                        lineWidth: 1,
                        fill: 0.1
                    },
                }
            ];


            var options = {
                xaxis: {
                    mode: "time",
                    tickSize: [3, "day"],
                    tickLength: 0,
                    axisLabel: "Date",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: 'Arial',
                    axisLabelPadding: 10,
                    color: "#d5d5d5"
                },
                yaxes: [{
                    position: "left",
                    max: 30,
                    color: "#d5d5d5",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: 'Arial',
                    axisLabelPadding: 3
                }, {
                    position: "right",
                    clolor: "#d5d5d5",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: ' Arial',
                    axisLabelPadding: 67
                }
                ],
                legend: {
                    noColumns: 1,
                    labelBoxBorderColor: "#000000",
                    position: "nw"
                },
                grid: {
                    hoverable: false,
                    borderWidth: 0
                }
            };

            function gd(year, month, day) {
                return new Date(year, month - 1, day).getTime();
            }

            var previousPoint = null, previousLabel = null;

            $.plot($("#flot-dashboard-chart"), dataset, options);
        });

    </script>
    @endsection
