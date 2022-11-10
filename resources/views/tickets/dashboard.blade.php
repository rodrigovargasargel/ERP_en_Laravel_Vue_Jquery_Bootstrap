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
                    <strong>Lista2</strong>
                </li>
            </ol>
        </div>
    </div >

    <div class="ibox-content">

        <div class=row> 
            <div><h2>Año 2021</h2></div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover dataTables-example" >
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
                            <tr><td >{{$ticket->area}}</td>
                                @foreach($estados as $index=>$estado)
                                    @if($ticket->estado==$estado->nombre)
                                    <td headers="{{$ticket->estado}}">{{$ticket->area}} -{{$ticket->estado}}- {{$ticket->cantidad}}</td>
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

                                    for($i=$corte;$i<=7;$i++){ ?>
                                   
                                        @if($ticket->estado==$estados[$i]->nombre)
                                        <td headers="{{$ticket->estado}}">{{$ticket->area}} -{{$ticket->estado}}- {{$ticket->cantidad}}</td>
                                        <?php $bandera1=$i+1; ?>
                                        @break
                                        @else
                                        <td></td>
                                        @endif
                                    <?php } ?>
                               
                                @else
                                </tr>
                                <tr><td>{{$ticket->area}}</td>
                                <?php $bandera1=0;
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
        <div class=row> 
            <div><h2>Año 2022</h2>
        {{$tickets_actual}}
        </div>
            <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover dataTables-example" >
                           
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
                            <tr><td >{{$ticket->area}}</td>
                                @foreach($estados as $index=>$estado)
                                    @if($ticket->estado==$estado->nombre)
                                    <td headers="{{$ticket->estado}}">{{$ticket->area}} -{{$ticket->estado}}- {{$ticket->cantidad}}</td>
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

                                    for($i=$corte;$i<=7;$i++){ ?>
                                   
                                        @if($ticket->estado==$estados[$i]->nombre)
                                        <td headers="{{$ticket->estado}}"><small>{{$ticket->area}} -{{$ticket->estado}}-</small> <h3> {{$ticket->cantidad}}</h3></td>
                                        <?php $bandera1=$i+1; ?>
                                        <?php break; ?>
                                        @else
                                        <td>bandera1= {{$bandera1}} - {{$estados[$i]->nombre}}</td>
                                        @endif
                                    <?php } ?>
                               
                                @else
                                </tr>
                                <tr><td>{{$ticket->area}}</td>
                                <?php $bandera1=0;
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
    @endsection  