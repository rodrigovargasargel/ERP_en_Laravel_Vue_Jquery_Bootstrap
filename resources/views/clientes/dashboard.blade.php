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
                <span class="label label-success pull-right">2024</span>
                <h5>Clientes Nuevos  en 2024</h5>
                <span class="pull-right"><button onclick="exportTableToExcel('tblData2')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$nuevos}}</h1>
                <!--<div class="stat-percent font-bold text-navy">% <i class="fa fa-level-up"></i></div>-->
                <small>Clientes nuevos 2024</small>

                <table border="1" class="table table-bordered" id="tblData2" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>Giro</th>
                                <th>Direccion</th>
                                <th>Correo</th>
                                <th>Contacto</th>
                                <th>Fecha Creacion</th>
                                <th>Tipo Cliente</th>
                                <th>Comentario</th>
                            </thead>
                            <tbody>
                            @foreach($list_clientes_nuevos as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->giro}}</td>
                                    <td>{{@$activados->direccion}}</td>
                                    <td>{{@$activados->correo}}</td>
                                    <td>{{@$activados->contacto}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->tipo_cliente}}</td>
                                    <td>{{@$activados->comentario}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                 </table>
            </div>
        </div>
     </div>  
            
   

        <div class="col-lg-3">
            <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <span class="label label-success pull-right">2024</span>
                        <h5>Clientes Activos en 2024</h5>
                        <span class="pull-right"><button onclick="exportTableToExcel('tblData3')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
                    </div>
                        <div class="ibox-content">
                            <h1 class="no-margins">{{$clientes_activos->count()}}</h1>
                            <!--<div class="stat-percent font-bold text-navy">% <i class="fa fa-level-up"></i></div>-->
                            <small>Clientes Activos 2024</small>

                            <table border="1" class="table table-bordered" id="tblData3" style="display:none;">
                                        <thead>
                                            <th>RUT</th>
                                            <th>Cliente</th>
                                            <th>Servicios Activos</th>
                                           
                                        </thead>
                                        <tbody>
                                        @foreach($clientes_activos as $index=>$activados)
                                            <tr>
                                                <td>{{@$activados->rut}}-{{@$activados->dv}}</td>
                                                <td>{{@$activados->nombre}}</td>
                                                <td>{{@$activados->servicios->count()}}</td>
                                                                              </tr>
                                        @endforeach
                                        </tbody>
                            </table>
                         </div>
            </div>
        </div>    

        <div class="col-lg-3">
                <div class="ibox float-e-margins" >
                    <div class="ibox-title" style="background-color:lightgrey; "">
                        <h5>Clientes Ingresados en 2023 </h5>
                        <span class="label label-success pull-right">2023</span>
                        <span class=" pull-right"><button onclick="exportTableToExcel('tblData11')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
               
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$clientes21->count()}}</h1>

                            <table border="1" class="table table-bordered" id="tblData11" style="display:none;">
                                 <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>Giro</th>
                                <th>Direccion</th>
                                <th>Correo</th>
                                <th>Contacto</th>
                                <th>Fecha Creacion</th>
                                <th>Tipo Cliente</th>
                                <th>Comentario</th>
                                </thead>
                                <tbody>
                               @foreach($clientes21 as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->giro}}</td>
                                    <td>{{@$activados->direccion}}</td>
                                    <td>{{@$activados->correo}}</td>
                                    <td>{{@$activados->contacto}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->tipo_cliente}}</td>
                                    <td>{{@$activados->comentario}}</td>
                                </tr>
                               @endforeach
                               </tbody>
                            </table>
                
                        <small>Clientes nuevos   2023 </small>
                    </div>
                 </div>
        </div>  

         <div class="col-lg-3">
             
                <div class="ibox float-e-margins" >
                    <div class="ibox-title" style="background-color:lightgrey; "">
                        <h5>Clientes Activos a diciembre 2023</h5>
                        <span class="label label-success pull-right">2023</span>
                        <span class=" pull-right"><button onclick="exportTableToExcel('tblData12')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
               
                    </div>
                    <div class="ibox-content">
                        <h1 class="no-margins">{{$clientes_21->count()}}</h1>

                            <table border="1" class="table table-bordered" id="tblData12" style="display:none;">
                                 <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>Giro</th>
                                <th>Direccion</th>
                                <th>Correo</th>
                                <th>Contacto</th>
                                <th>Fecha Creacion</th>
                                <th>Tipo Cliente</th>
                                <th>Comentario</th>
                                </thead>
                                <tbody>
                               @foreach($clientes_21 as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->giro}}</td>
                                    <td>{{@$activados->direccion}}</td>
                                    <td>{{@$activados->correo}}</td>
                                    <td>{{@$activados->contacto}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->tipo_cliente}}</td>
                                    <td>{{@$activados->comentario}}</td>
                                </tr>
                               @endforeach
                               </tbody>
                            </table>
                
                        <small>Clientes imgresaros en  2023 </small>
                    </div>
                 </div>


         </div>      
</div>
<div class="row">

    <div class="col-lg-3">
       <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">2024</span>
                <h5>Nuevos Servicios Activos en 2024</h5>
                <span class="pull-right"><button onclick="exportTableToExcel('tblData4')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$lista_servicios_activos->count()}}</h1>
                <!--<div class="stat-percent font-bold text-success">% <i class="fa fa-bolt"></i></div>-->
                <small></small>

                <table border="1" class="table table-bordered" id="tblData4" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                            </thead>
                            <tbody>
                            @foreach($lista_servicios_activos as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
            </div>
        </div>
    </div>



  
    <div class="col-lg-3">
       <div class="ibox float-e-margins">
            <div class="ibox-title">
                <span class="label label-success pull-right">2024</span>
                <h5> Total Servicios Activos en 2024</h5>
                <span class="pull-right"><button onclick="exportTableToExcel('tblData9')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$activos}}</h1>
                <!--<div class="stat-percent font-bold text-success">% <i class="fa fa-bolt"></i></div>-->
                <small></small>

                <table border="1" class="table table-bordered" id="tblData9" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                                <th>Edtado</th>
                            </thead>
                            <tbody>
                            @foreach($servicios_a as $index=>$activados)
                           
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                    <td>{{@$activados->EstatuServicio}}</td>
                                </tr>
                             
                            @endforeach
                            </tbody>
                        </table>
            </div>
        </div>
    </div>  



    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5>Corte Comercial en 2024</h5>
                <span class="label label-success pull-right">2024</span>
                 <span class=" pull-right"><button onclick="exportTableToExcel('tblData5')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
                
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$corte}}</h1>
               <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
              
                     <table border="1" class="table table-bordered" id="tblData5" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Fecha Corte</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                                <th>Estado</th>
                            </thead>
                            <tbody>
                            @foreach($lscc as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->fecha_modificacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                     <td>{{@$activados->estado}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

            </div>
        </div>
    </div>    


    <div class="col-lg-3">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                 <h5>Termino de Contrato en 2024</h5>
                <span class="label label-success pull-right">2024</span>
                <span class=" pull-right"><button onclick="exportTableToExcel('tblData6')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
               
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$termino}}</h1>

                 <table border="1" class="table table-bordered" id="tblData6" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Fecha Corte</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                                <th>Estado</th>
                            </thead>
                            <tbody>
                            @foreach($lstc as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->fecha_modificacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                     <td>{{@$activados->estado}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
                <small>Servicios con Término de Contrato</small>
            </div>
        </div>
    </div>

   
<div class="row">

    <div class="col-lg-3">
        <div class="ibox float-e-margins" >
            <div class="ibox-title" style="background-color:lightgrey; "">
                 <h5> Servicios Activados a Diciembre 2023</h5>
                <span class="label label-success pull-right">2023</span>
                <span class=" pull-right"><button onclick="exportTableToExcel('tblData10')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
               
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$activos21}}</h1>

                 <table border="1" class="table table-bordered" id="tblData10" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Fecha Modificacion</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                                <th>Estado</th>
                            </thead>
                            <tbody>
                            @foreach($lst_servicios_a21 as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->fecha_modificacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                     <td>{{@$activados->estado}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
                <small> Servicios Activados en  2023 </small>
            </div>
        </div>
    </div>



    <div class="col-lg-3">
        <div class="ibox float-e-margins" >
            <div class="ibox-title" style="background-color:lightgrey; "">
                 <h5>Termino de Contrato en 2023</h5>
                <span class="label label-success pull-right">2023</span>
                <span class=" pull-right"><button onclick="exportTableToExcel('tblData7')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
               
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$termino21}}</h1>

                 <table border="1" class="table table-bordered" id="tblData7" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Fecha Corte</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                                <th>Estado</th>
                            </thead>
                            <tbody>
                            @foreach($lst_srv_tc_21 as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->fecha_modificacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                     <td>{{@$activados->estado}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
                <small>Servicios con Término de Contrato 2022</small>
            </div>
        </div>
    </div>


    <div class="col-lg-3">
        <div class="ibox float-e-margins" >
            <div class="ibox-title" style="background-color:lightgrey; "">
                 <h5>Corte Comercial en 2023</h5>
                <span class="label label-success pull-right">2023</span>
                <span class=" pull-right"><button onclick="exportTableToExcel('tblData8')" class="text-info"><i class="fa fa-file-excel-o"></i> Excel</button> 
               
            </div>
            <div class="ibox-content">
                <h1 class="no-margins">{{$cc21}}</h1>

                 <table border="1" class="table table-bordered" id="tblData8" style="display:none;">
                            <thead>
                                <th>RUT</th>
                                <th>Cliente</th>
                                <th>descripcion</th>
                                <th>Codigo</th>
                                <th>Conexion</th>
                                <th>Valor UF</th>
                                <th>Fecha Creacion</th>
                                <th>Fecha Corte</th>
                                <th>Plan</th>
                                <th>Velocidad</th>
                                <th>Estado</th>
                            </thead>
                            <tbody>
                            @foreach($lst_srv_cc_21 as $index=>$activados)
                                <tr>
                                    <td>{{@$activados->Rut}}-{{@$activados->dv}}</td>
                                    <td>{{@$activados->nombre}}</td>
                                    <td>{{@$activados->descripcion}}</td>
                                    <td>{{@$activados->codigo}}</td>
                                    <td>{{@$activados->conexion}}</td>
                                    <td>{{@$activados->valor}}</td>
                                    <td>{{@$activados->fecha_creacion}}</td>
                                    <td>{{@$activados->fecha_modificacion}}</td>
                                    <td>{{@$activados->PLAN}}</td>
                                    <td>{{@$activados->Velocidad}}</td>
                                     <td>{{@$activados->estado}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                <!-- <div class="stat-percent font-bold text-warning">% <i class="fa fa-level-down"></i></div>-->
                <small>Servicios con Corte Comercial 2023</small>
            </div>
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
                    <div class="ibox-title " style="background-color: aquamarine">
                        <h5>Distribución según formas de pago últimos 3 meses (mover mouse sobre el gráfico)</h5>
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
                <div class="table-responsive">
                    <table class="table">
                      <thead class="">
                        <th bgcolor="aqua">Forma de Pago</th>
                        <th bgcolor="aqua"> Pagos realizados ultimos 3 meses</th>
                      </thead>
                        <tbody>
                            @foreach($formas_de_pago as $fpago)
                            <tr>
                                <td>{{$fpago->nombre}}</td>
                                <td>{{$fpago->contador}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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


<script>

</script>

</body>
</html>

@endsection
@section("mijava")

    <script>

        $(document).ready(function () {

            //*************histograma**************************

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

            // grafico pastel ************************************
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
