@extends('layouts.app')

@section('content')

        <!DOCTYPE html>
<html>
<head>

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
        <h3><img src="{!! asset('img/logo_ico.png') !!}">  DASHBOARD - Tabla Resumen</h3>


        <hr>

        <div class="row">
           <div class="col-lg-7">
            <div class="table-responsive">
                <div><span class="pull-right"><button onclick="exportTableToExcel('tblnum')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button></div>
                <table border="1" id="tblnum" class="table table-striped table-bordered">

                    <thead>
                    <th>Estado/MES</th>
                    <th>Ene</th>
                    <th>Feb</th>
                    <th>Mar</th>
                    <th>Abr</th>
                    <th>May</th>
                    <th>Jun</th>
                    <th>Jul</th>
                    <th>Ago</th>
                    <th>Sep</th>
                    <th>Oct</th>
                    <th>Nov</th>
                    <th>Dic</th>
                    </thead>
                    <tbody>
                    @foreach($estados as $estado)
                        <?php $bandera=0;
                        $contador_columna=1;
                        $ene=0;
                        $feb=0;
                        $mar=0;
                        $abr=0;
                        $may=0;
                        $jun=0;
                        $jul=0;
                        $ago=0;
                        $sep=0;
                        $oct=0;
                        $nov=0;
                        $dic=0;

                        ?>
                        <tr>
                            <td>{{$estado->estado}}</td>
                        @foreach($sql as $index=>$consulta)

                               @if($estado->id==$consulta->estados_id)
                                    <?php
                                    if ($bandera==0){
                                        for ($i=1; $i<$consulta->mes; $i++){
                                            echo '<td></td>';
                                            $contador_columna++;
                                        }
                                        $bandera=1;
                                    }
                                    ?>

                                 <td >{{$consulta->total}} </td>
                                 <?php $contador_columna++;?>
                               @endif


                        @endforeach
                            <?php

                            if ($contador_columna<12){
                                for($i=$contador_columna;$i<=12;$i++){
                                    echo '<td></td>';
                                }
                            }
                            ?>

                        </tr>
                    @endforeach
                    <tr>
                        @foreach($sql as $index=>$consulta)
                            <?php
                            if ($consulta->mes == 1)
                                $ene=$ene+$consulta->total;
                            if ($consulta->mes == 2)
                                $feb=$feb+$consulta->total;
                            if ($consulta->mes == 3)
                                $mar=$mar+$consulta->total;
                            if ($consulta->mes == 4)
                               $abr=$abr+$consulta->total;

                            if ($consulta->mes == 5)
                                $may=$may+$consulta->total;
                            if ($consulta->mes == 6)
                                $jun=$jun+$consulta->total;
                            if ($consulta->mes == 7)
                                $jul=$jul+$consulta->total;
                            if ($consulta->mes == 8)
                                $ago=$ago+$consulta->total;

                            if ($consulta->mes == 9)
                                $sep=$sep+$consulta->total;
                            if ($consulta->mes == 10)
                                $oct=$oct+$consulta->total;
                            if ($consulta->mes == 11)
                                $nov=$nov+$consulta->total;
                            if ($consulta->mes == 12)
                                $dic=$dic+$consulta->total;
                            ?>
                        @endforeach
                        <td>Total </td><td>{{$ene}}</td><td>{{$feb}}</td><td>{{$mar}}</td><td>{{$abr}}</td><td>{{$may}}</td><td>{{$jun}}</td><td>{{$jul}}</td><td>{{$ago}}</td><td>{{$sep}}</td><td>{{$oct}}</td><td>{{$nov}}</td><td>{{$dic}}</td>
                    </tr>
                    </tbody>


                </table>
             </div>
           </div>
            <div class="col-lg-5"></div>
        </div>
        <hr>
        <div class="row">
            <div class="col-lg-7">
                <div class="table-responsive">
                    <div><span class="pull-right"><button onclick="exportTableToExcel('tblData')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button></div>
                    <table  id="tblData" class="table table-striped table-bordered " border="1">
                        <thead>
                        <th>Estado/MES</th>
                        <th>Ene</th>
                        <th>Feb</th>
                        <th>Mar</th>
                        <th>Abr</th>
                        <th>May</th>
                        <th>Jun</th>
                        <th>Jul</th>
                        <th>Ago</th>
                        <th>Sep</th>
                        <th>Oct</th>
                        <th>Nov</th>
                        <th>Dic</th>
                        </thead>
                        <tbody>
                        @foreach($estados as $estado)
                            <?php $bandera=0;
                            $contador_columna=1;
                            $porc=0;


                            ?>
                            <tr>
                                <td>{{$estado->estado}}</td>
                                @foreach($sql as $index=>$consulta)


                                    @if($estado->id==$consulta->estados_id)
                                        <?php
                                        if ($bandera==0){
                                            for ($i=1; $i<$consulta->mes; $i++){
                                                echo '<td></td>';
                                                $contador_columna++;
                                            }
                                            $bandera=1;
                                        }
                                        ?>
                                        <?php
                                        if ($consulta->mes == 1)
                                            $porc=($consulta->total/$ene)*100;

                                        if ($consulta->mes == 2)
                                            $porc=($consulta->total/$feb)*100;
                                        if ($consulta->mes == 3)
                                            $porc=($consulta->total/$mar)*100;
                                        if ($consulta->mes == 4)
                                            $porc=($consulta->total/$abr)*100;

                                        if ($consulta->mes == 5)
                                            $porc=($consulta->total/$may)*100;
                                        if ($consulta->mes == 6)
                                            $porc=($consulta->total/$jun)*100;
                                        if ($consulta->mes == 7)
                                            $porc=($consulta->total/$jul)*100;
                                        if ($consulta->mes == 8)
                                            $porc=($consulta->total/$ago)*100;

                                        if ($consulta->mes == 9)
                                            $porc=($consulta->total/$sep)*100;
                                        if ($consulta->mes == 10)
                                            $porc=($consulta->total/$oct)*100;
                                        if ($consulta->mes == 11)
                                            $porc=($consulta->total/$nov)*100;
                                        if ($consulta->mes == 12)
                                            $porc=($consulta->total/$dic)*100;
                                        ?>
                                        <td >{{number_format($porc,0,',','.')}}%</td>
                                        <?php $contador_columna++;?>
                                    @endif


                                @endforeach
                                <?php

                                if ($contador_columna<12){
                                    for($i=$contador_columna;$i<=12;$i++){
                                        echo '<td></td>';
                                    }
                                }
                                ?>

                            </tr>
                        @endforeach
                        <tr>
                            @foreach($sql as $index=>$consulta)

                            @endforeach
                            <td> </td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                        </tr>
                        </tbody>


                    </table>
                </div>

            </div>
            <div class="col-lg-5"></div>
        </div>




</body>
</html>
@endsection
@section('mijava')
    <script>

        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Estadisticas de Factibilidades'},
                    {extend: 'pdf', title: 'Estadisticas de Factibilidades'},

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
            $('.dataTables-example2').DataTable({
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Estadisticas de Factibilidades'},
                    {extend: 'pdf', title: 'Estadisticas de Factibilidades'},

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
