<?php use \App\Models\OcSolicitud;  ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Email Teledata ERP</title>
  <style type="text/css">
      body{ font-family: "Times New Roman", Times, serif; }
      h4{ margin-top: 5px; margin-bottom: 5px; }
      .titulo{ max-height:50px; width:100%; background-color:pink; padding:1em; text-align:center; color:#000000; }
      .sub-titulo{ color: #263238; }
      .mensaje{ background-color:#F5F5F5; width:100%; padding:1em; }
      .parrafo{ color:#424242; font-weight: normal;}
      .footer{ background-color:#9E9E9E; max-height:50px; min-height: 50px; padding:1em; color:#ffffff; }
      .titulo2{ max-height:50px; width:50%; background-color:pink; padding:1em; text-align:center; color:#000; }
  </style>
</head>
<body>
  <div class="titulo">
      {{ $titulo }}
  </div>
  <div class="mensaje">
    @if ( $tipo == OcSolicitud::STATUS_CREADA )
        <h4 class="sub-titulo">Se ha generado la solicitud N° {{ $soli->id }}, favor revisar para aprobar o rechazar<span class="parrafo"></span></h4>
    @endif

    @if ( $tipo == OcSolicitud::STATUS_RECHAZADA )
        <h4 class="sub-titulo">Se ha rechazado la solicitud N° {{ $soli->id }} <span class="parrafo"></span></h4>
    @endif

    @if ( $tipo == OcSolicitud::STATUS_APROBADA )
        <h4 class="sub-titulo">Se ha aprobado la solicitud N° {{ $soli->id }} <span class="parrafo"></span></h4>
    @endif

    <h4 class="sub-titulo">Solicitud N°: 
      <span class="parrafo">{{ $soli->id }}</span> 
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp; 
      Estado: 
      <span class="parrafo">{{ @$soli->statusName() }}</span>
    </h4>

    <h4 class="sub-titulo">Usuario creador de solicitud :
      <span class="parrafo">{{ @$soli->usuario_creador->nombre }} </span>
      &nbsp;&nbsp; |  &nbsp; &nbsp; Area:
      <span class="parrafo">{{ @$soli->usuario_creador->area->nombre }} </span>
    </h4>

    <h4 class="sub-titulo">Fecha Creación:
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($soli->fecha_solicitud)) }} </span>
    </h4>

    <h4 class="sub-titulo">Usuario asignado para aprobar :
      <span class="parrafo">{{ @$soli->usuario_aprobador->nombre }} </span>
      &nbsp;&nbsp; |  &nbsp; &nbsp; Area:
      <span class="parrafo">{{ @$soli->usuario_aprobador->area->nombre }} </span>
    </h4>

    <h4 class="sub-titulo">Proveedor:
      <span class="parrafo">{{ @$soli->proveedores->nombre }}</span>
    </h4>

    <h4 class="sub-titulo">Observaciones:
      <span class="parrafo">{{ @$soli->observaciones }}</span>
    </h4>

    <h4 class="sub-titulo">Link:
      <span class="parrafo">{{ route('solicitudes.index') }}</span>
    </h4>
    <hr>

    <h4 class="sub-titulo">Equipos / materiales solicitados: </h4>

    @foreach ($soli->oc_solicitud_detalle as $fila)
      <h4 class="sub-titulo"> - {{ $fila->cantidad }} &nbsp; {{ @$fila->productos->descripcion. " " . @$fila->productos->marca->nombre . " " . @$fila->productos->modelo->nombre  }} {{ $fila->producto_nombre }} </h4>
    @endforeach



  </div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP.
  </div>
</body>
</html>