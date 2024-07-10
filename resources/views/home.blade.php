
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
        <div>@php echo ("hii ". $tickets_creados);@endphp</div>
        <div class="ibox float-e-margins collapsed">
            <div class="ibox-title">
                <div>@php echo ("hii ". $tickets_gestionados);@endphp</div>
                <h1><b> @php echo count($pendientes); @endphp Servicios pendientes de Activaciónnn: </b></h1>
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


<!--<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h1><i class="fa fa-ticket"></i> TICKETS   <span class="text-danger"> Últimos 30 dias </span></h1>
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
                                <h2 class="no-margins">{{$tot_ticket}}</h2>
                                <h3>Total Tickets  </h3>
                                <div class="stat-percent">100% <i class="fa fa-level-up text-navy"></i></div>
                                <div class="progress progress-mini">
                                    <div style="width: 100%;" class="progress-bar"></div>
                                </div>
                            </li>
                            @foreach($contador_tickets as $ct)
                                <li>
                                    <h2 class="no-margins">{{$ct->cantidad}}</h2>
                                    <h3> Tickets {{$ct->estado}} año 2024</h3>
                                    <div class="stat-percent">{{number_format(($ct->cantidad/$tot_ticket)*100,'1',',','.')}}% </div>
                                    <div class="progress progress-mini">
                                        <div style="width:{{($ct->cantidad/$tot_ticket)*100}}%;" class="progress-bar"></div>
                                    </div>
                                </li>
                                @endforeach
                            <li>

                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-success pull-right">2024</span>
                                <h5>Promedio Tickets Procesados x Dia</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins"><div id="promedios"></div></h1>
                                <!--<div class="stat-percent font-bold text-navy">% <i class="fa fa-level-up"></i></div>-->
                                <small>Totalizando creados y gestionados  </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>-->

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

            var tempArray = <?php echo json_encode($tickets_creados); ?>;
            var tempArray2 = <?php echo json_encode($tickets_gestionados); ?>;
           //console.log("holaaa"+ tempArray);
            var cont=0;
            var contn=0;
            var cont2=0;
            var conta=0;
            var sum_creados=0;
            var sum_gestionados=0;
            var sum_procesados=0;
            var prom_procesados=0;
            var options = {
                responsive: true,
                legend: {
                    display: true,
                    labels: {
                        fontColor: 'rgb(255, 99, 132)'
                    }
                },
                grid: {
                    hoverable: true,
                    borderWidth: 0,

                    tooltips: {
                        mode: 'index',
                        intersect: false
                    },
                    hover: {
                        mode: 'index',
                        intersect: false
                    },
                    display: true,
                    scaleLabel: {
                        display: true

                    }
                },


                xaxis: {
                    mode: "time",
                    tickSize: [3, "day"],
                    tickLength: 0,
                    axisLabel: "Date",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: 'Arial',
                    axisLabelPadding: 10,
                    color: "#d5d5d5",
                    display: true,
                    scaleLabel: {
                        display: true

                    }
                },
                yaxes: [{
                    position: "left",
                    max: 30,
                    color: "#c1b8c6",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: 'Arial',
                    axisLabelPadding: 2,
                    display: true,
                    scaleLabel: {
                        display: true

                    }

                }, {
                    position: "right",
                    clolor: "#d5d5d5",
                    axisLabelUseCanvas: true,
                    axisLabelFontSizePixels: 12,
                    axisLabelFontFamily: ' Arial',
                    axisLabelPadding: 67
                }
                ]

            };

            tempArray.forEach(function() {

                console.log("holaaa Creados!" +  tempArray[conta].mes + "  "+ tempArray[conta].cantidad);
                sum_creados=parseInt(sum_creados)+parseInt(tempArray[conta].cantidad);
                conta=parseInt(conta)+1;

            })
            tempArray2.forEach(function() {

                console.log("holaaa gestionados!"+ tempArray2[cont2].cantidad + "Mes"+ tempArray2[cont2].mes );
                sum_gestionados=parseInt(sum_gestionados)+parseInt(tempArray2[cont2].cantidad);
                cont2=parseInt(cont2)+1;

            })

            sum_procesados = parseInt(sum_gestionados)+parseInt(sum_creados);
            console.log('sumprocesados: '+sum_procesados);
            prom_procesados=sum_procesados;
            console.log('procesados: '+prom_procesados);
            prom_procesados=parseInt(prom_procesados);
            $('#promedios').html('<h1><strong>prooo'+prom_procesados+'</h1></strong>');
            var tkt_creados="[gd(20 10, "+tempArray[0].mes+"), "+tempArray[0].cantidad+"]";
            var tkt_modificados="[gd(2024, 10, "+tempArray2[0].mes+"), "+tempArray2[0].cantidad+"]";






            console.log("creados: "+tkt_creados);
            console.log("modificados: "+tkt_modificados);
            //Flot Bar Chart


          //  var ctx2 = document.getElementById("barChart").getContext("2d");
           // new Chart(ctx2, {type: 'bar', data: barData, options:barOptions});



            // tikets********************************************************



            var data2 = [

                /*[gd(2021, tempArray[0].mes,  tempArray[0].dia), tempArray[0].cantidad],
                [gd(2021, 10, 1), 9] , [gd(2021, 10, 1), 9] , [gd(2021, 10, 4), 19] , [gd(2021, 10, 5), 8] ,
                [gd(2021, 10, 6), 5] , [gd(2021, 10, 7), 18] , [gd(2021, 10, 8), 7] , [gd(2021, 10, 9), 4] ,
                [gd(2021, 10, 10), 2] , [gd(2021, 10, 11), 4] , [gd(2021, 10, 12), 6] , [gd(2021, 10, 13), 2] ,
                [gd(2021, 10, 14), 3] , [gd(2021, 10, 15), 13] , [gd(2021, 10, 16), 1] , [gd(2021, 10, 17), 2] ,
                [gd(2021, 10, 18), 1] , [gd(2021, 10, 19), 7] , [gd(2021, 10, 20), 10] , [gd(2021, 10, 21), 8] ,
                [gd(2021, 10, 22), 5] , [gd(2021, 10, 23), 3] , [gd(2021, 10, 24), 3] , [gd(2021, 10, 25), 11] ,
                [gd(2021, 10, 26), 5]
                /*[gd(2012, 3, 1), 7], [gd(2012, 3, 2), 6], [gd(2012, 3, 3), 4], [gd(2012, 3, 4), 8],*/
              
            ];

            tempArray.forEach(function() {
                
                console.log ('mesi '+tempArray[contn].mes + " dia: "+tempArray[contn].dia+ "canr "+tempArray[contn].cantidad);
                data2.push([gd(2024, tempArray[contn].mes,tempArray[contn].dia ), tempArray[contn].cantidad]);
                contn=parseInt(contn)+1;
            })

           /* var data3 = [

                [gd(2024, tempArray2[0].mes,  tempArray2[0].dia), tempArray2[0].cantidad],



            ];
            cont2=0;
            tempArray2.forEach(function() {
                console.log('mdia'+tempArray2[cont2].dia + 'cantidad: '+tempArray2[cont2].cantidad + 'cont '+ cont2)
                data3.push([gd(2021, tempArray2[cont2].mes, tempArray2[cont2].dia ), tempArray2[cont2].cantidad]);

                sum_gestionados=parseInt(sum_gestionados)+parseInt(tempArray2[cont2].cantidad);
                cont2=parseInt(cont2)+1;
            })


            console.log("hellocito..+ " + data2);
            console.log("holaaaacito..+ " + data3);*/

            var dataset = [
                /*{
                    label: "Tickets Gestionados ",
                    data: data3,
                    color: "#18b339",
                    options: options,
                    display: true,
                    scaleLabel: {
                        display: true

                    },
                    bars: {
                        show: true,
                        align: "center",
                        barWidth: 24 * 60 * 60 * 900,
                        lineWidth: 0,

                    }

                },*/ {
                    label: "Tickets Creados",
                    data: data2,
                    display: true,
                    scaleLabel: {
                        display: true

                    },
                    //yaxis: 2,
                    color: "#1c2ec6",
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




            function gd(year, month, day) {
                return new Date(year, month - 1, day).getTime();
            }

            var previousPoint = null, previousLabel = null;

            $.plot($("#flot-dashboard-chart"), dataset, options);
        });

    </script>
    @endsection

