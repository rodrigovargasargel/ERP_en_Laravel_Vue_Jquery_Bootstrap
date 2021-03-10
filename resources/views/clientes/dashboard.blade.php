@extends('layouts.app')

@section('content')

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
<div class="row">
    <?php
        $suma_pagos=$formas_de_pago->sum('contador');
    ?>




            <div class="col-lg-6">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Distribución según formas de pago (mover mouse sobre el gráfico)</h5>
                    </div>
                    <div class="ibox-content">
                        <div>
                            <div id="pie"></div>
                        </div>
                    </div>
                </div>
            </div>


        <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Promedio de dias que tarda en pagar cada cliente</h5>
                    <span class="pull-right"><button onclick="exportTableToExcel('tblData22')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button>  </span>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table stripped-table" id="tblData22">
                        <thead>

                        <th>Nombre Cliente</th>
                        <th>Promedio Dias </th>
                        </thead>

                         <tbody>
                         @foreach($promedios as $promedio)
                            <tr>
                            <td>{{$promedio->nombre}}</td>
                                <td>{{round( $promedio->diferencias, 0, PHP_ROUND_HALF_UP)}}</td>
                            </tr>
                          @endforeach
                         </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>



</div>


<script>

</script>

</body>
</html>

@endsection
@section("mijava")

    <script>

        $(document).ready(function () {
            c3.generate({
                bindto: '#pie',
                data:{
                    columns: [
                        <?php $x=0;
                        foreach ($formas_de_pago as $fp ){
                            if (($fp->nombre != "Cheque de a fecha" ) &&($fp->nombre != "Saldo a favor cliente")&&($fp->nombre != "Otro")&&($fp->nombre != "Transbank"))
                            {
                                    if ($x==0){
                                    echo  "['".  $fp['nombre']. "',". $fp['contador']."]";
                                    $x=1;
                                }else{
                                    echo  ",['".  $fp['nombre']. "',". $fp['contador']."]";
                                }
                            }
                        }  ?>
                    ],

                    type : 'pie'
                }
            })

            })

        function exportTableToExcel(tableID){

            var  filename = 'tabla';
            var downloadLink;
            var dataType = 'application/vnd.ms-excel';
            var tableSelect = document.getElementById(tableID);
            var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

            // Specify file name
            filename = filename?filename+'.xls':'excel_data.xls';

            // Create download link element
            downloadLink = document.createElement("a");

            document.body.appendChild(downloadLink);

            if(navigator.msSaveOrOpenBlob){
                var blob = new Blob(['\ufeff', tableHTML], {
                    type: dataType
                });
                navigator.msSaveOrOpenBlob( blob, filename);
            }else{
                // Create a link to the file
                downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

                // Setting the file name
                downloadLink.download = filename;

                //triggering the function
                downloadLink.click();
            }
        }
    </script>



    @endsection
