@extends('layouts.app')
@section('title')
    Tickets
@endsection
@section('content')
    <?php
    if (isset($area_old)){
        $areaold=$area_old;
    }
    else{
        $areaold="0";
    }
    use Carbon\Carbon;

    ?>

    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Tickets</a>
                </li>
                <li class="active">
                    <strong>dashboard</strong>
                </li>
            </ol>
        </div>
    </div >

    <div class="ibox-content">

        <div class=row> 
            <div class="col-lg-8">
                <div><h2>Año 2021</h2> <button onclick="exportTableToExcel('tblData6')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> </div>
                <div class="table-responsive">
                     <table class="table table-striped table-bordered table-hover dataTables-example" id="tblData6" >
                               
                    <thead>
                        <tr>
                            <th>Area</th>
                            @foreach ($estados as $estado)
                            <th id="{{$estado->nombre}}">{{@$estado->nombre}}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                            <?php $area=0; 
                            $bandera1=0;
                            $vuelta=1;
                            ?>
                            @foreach ($tickets_actual as $index=>$ticket)
                            
                                @if($index==0)
                                <tr><th >{{$ticket->area}}</th>
                                    @foreach($estados as $index=>$estado)
                                        @if($ticket->estado==$estado->nombre)
                                        <td headers="{{$ticket->estado}}"><h3> {{$ticket->cantidad}}</h3></td>
                                        <?php $bandera1=$index; ?>
                                        @break
                                        @else
                                        <td></td>
                                        @endif
                                    @endforeach
                                @else
                                    @if ($ticket->area==$area)
                                        <?php 
                                        if ($vuelta==1){
                                        $corte=$bandera1+1;
                                        }
                                        else{

                                        $corte=$bandera1;
                                        }

                                        for($i=$corte+1;$i<=7;$i++){ ?>
                                       
                                            @if($ticket->estado==$estados[$i]->nombre)
                                            <td headers="{{$ticket->estado}}"><!--<small>{{$ticket->area}} -{{$ticket->estado}}-</small>--> <h3> {{$ticket->cantidad}}</h3></td>
                                            <?php $bandera1=$i; ?>
                                            <?php break; ?>
                                            @else
                                            <td></td>
                                            @endif
                                        <?php } ?>
                                   
                                    @else
                                    </tr>
                                    <tr><th>{{$ticket->area}} </th>
                                    <?php $bandera1=0; ?>
                                     @foreach($estados as $index=>$estado)
                                        @if($ticket->estado==$estado->nombre)
                                        <td headers="{{$ticket->estado}}"><!--<small>{{$ticket->area}} -{{$ticket->estado}}-</small>--><h3>{{$ticket->cantidad}}</h3></td>
                                        <?php $bandera1=$index; ?>
                                        @break
                                        @else
                                         <td></td>
                                        @endif
                                    @endforeach
                                    <?php
                                    $vuelta=2; 

                                    ?>
                                    @endif
                                @endif
                                

                               
                                
                                
                            <?php 
                            $area=$ticket->area;
                            ?> 
                            @endforeach
                        </tbody>
            
            
                </table>
                
                </div>
            </div>   
        </div>
        <div class=row> 
            <div class="col-lg-8">
                <div><h2>Año 2022</h2> <button onclick="exportTableToExcel('tblData7')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> </div>
                <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example"  id="tblData7">
                               
                <thead>
                        <tr>
                            <th>Area</th>
                            @foreach ($estados as $estado)
                            <th id="{{$estado->nombre}}">{{@$estado->nombre}}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                            <?php $area=0; 
                            $bandera1=0;
                            $vuelta=1;
                            ?>
                            @foreach ($tickets_anterior as $index=>$ticket)
                            
                                @if($index==0)
                                <tr><th >{{$ticket->area}}</th>
                                    @foreach($estados as $index=>$estado)
                                        @if($ticket->estado==$estado->nombre)
                                        <td headers="{{$ticket->estado}}"><!--<small>{{$ticket->area}} -{{$ticket->estado}}-</small>--><h3> {{$ticket->cantidad}}</h3></td>
                                        <?php $bandera1=$index; ?>
                                        @break
                                        @else
                                        <td></td>
                                        @endif
                                    @endforeach
                                @else
                                    @if ($ticket->area==$area)
                                        <?php 
                                        if ($vuelta==1){
                                        $corte=$bandera1+1;
                                        }
                                        else{

                                        $corte=$bandera1;
                                        }

                                        for($i=$corte+1;$i<=7;$i++){ ?>
                                       
                                            @if($ticket->estado==$estados[$i]->nombre)
                                            <td headers="{{$ticket->estado}}"><!--<small>{{$ticket->area}} -{{$ticket->estado}}-</small>--><h3> {{$ticket->cantidad}}</h3></td>
                                            <?php $bandera1=$i; ?>
                                            <?php break; ?>
                                            @else
                                            <td></td>
                                            @endif
                                        <?php } ?>
                                   
                                    @else
                                    </tr>
                                    <tr><th>{{$ticket->area}} </th>
                                    <?php $bandera1=0; ?>
                                     @foreach($estados as $index=>$estado)
                                        @if($ticket->estado==$estado->nombre)
                                        <td headers="{{$ticket->estado}}"><!--<small>{{$ticket->area}} -{{$ticket->estado}}-</small>--><h3>{{$ticket->cantidad}}</h3></td>
                                        <?php $bandera1=$index; ?>
                                        @break
                                        @else
                                         <td></td>
                                        @endif
                                    @endforeach
                                    <?php
                                    $vuelta=2; 

                                    ?>
                                    @endif
                                @endif
                                

                               
                                
                                
                            <?php 
                            $area=$ticket->area;
                            ?> 
                            @endforeach
                        </tbody>
            
            
                </table>
                
                </div>
             </div>   
        </div>   
        
    </div>   
    @endsection  
    @section("mijava")

    <script>

       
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
