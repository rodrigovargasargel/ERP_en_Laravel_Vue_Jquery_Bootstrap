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
      .titulo{ max-height:50px; width:100%; background-color:darkslateblue; padding:1em; text-align:center; color:#fff; }
      .sub-titulo{ color: #263238; }
      .mensaje{ background-color:#F5F5F5; width:100%; padding:1em; }
      .parrafo{ color:#424242; font-weight: normal;}
      .footer{ background-color:#9E9E9E; max-height:50px; min-height: 50px; padding:1em; color:#ffffff; }
      .titulo2{ max-height:50px; width:50%; background-color:darkslateblue; padding:1em; text-align:center; color:#fff; }
  </style>
</head>
<body>
  <div class="titulo">
      {{ $titulo }}
  </div>
  <div class="mensaje">
    @if ( $tipo == 3 )
        <h4 class="sub-titulo">Se ha Modificado el ticket N° {{ $ticket->id}}, Esta es la nueva información del ticket<span class="parrafo"></span></h4>
    @endif

    <h4 class="sub-titulo">Ticket N°: 
      <span class="parrafo">{{ $ticket->id }}</span> 
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp; 
      Estado: 
      <span class="parrafo">{{ @$ticket->ticket_estado->nombre }}</span>
      <!--|
      Prioridad: 

      <span class="parrafo">{{ @$ticket->prioridad_id}}</span>-->
    </h4>
    <h4 class="sub-titulo">Fecha Creación:
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($ticket->created_at)) }} {{ @date("H:i", @strtotime($ticket->created_at)) }}</span>
      <!--&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp;
      Fecha Visita:
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($ticket->fecha_visita)) }} {{ @date("H:i", @strtotime($ticket->hora_visita)) }}</span>


      <span class="parrafo">{{ @$ticket->prioridad_id }} </span>-->
    </h4>
      <!--
          <h4 class="sub-titulo">Fecha Evento:
            <span class="parrafo">
              @if (($ticket->fecha_evento != null) && ($ticket->fecha_evento != ""))
                {{ @date("d-m-Y", @strtotime($ticket->fecha_evento)) }} {{ @date("H:i", @strtotime($ticket->hora_evento)) }}
              @else
                -
              @endif

            </span>
            &nbsp;&nbsp;&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp;
            Fecha Visita:
            <span class="parrafo">
              @if (($ticket->fecha_visita != null) && ($ticket->fecha_visita != ""))
                {{ @date("d-m-Y", @strtotime($ticket->fecha_visita)) }} {{ @date("H:i", @strtotime($ticket->hora_visita)) }}
              @else
                No Agendado
              @endif
            </span>
      <span class="parrafo">{{ @$ticket->prioridad_id}}</span>
    -->
    </h4>
    <h4 class="sub-titulo">Fecha Creación:
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($ticket->created_at)) }} {{ @date("H:i", @strtotime($ticket->created_at)) }}</span>
      <!--&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp;
      Fecha Visita:
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($ticket->fecha_visita)) }} {{ @date("H:i", @strtotime($ticket->hora_visita)) }}</span>-->

    </h4>
    <h4 class="sub-titulo">Origen:
      <span class="parrafo">{{ @$ticket->ticket_origen->nombre }}</span>
      &nbsp;@if ($ticket->area_id == 3)&nbsp;&nbsp;&nbsp;
     Tipo:
      <span class="parrafo">{{ @$ticket->ticket_tipo->nombre }}</span>
      @endif
    </h4>
    <h4 class="sub-titulo">Area:
      <span class="parrafo">{{ @$ticket->ticket_area->nombre }}</span>
     <!--  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp;
      Nivel: <span class="parrafo">{{ @$ticket->ticket_nivel->nombre }}</span>-->

    </h4>
      <h4 class="sub-titulo">Creado Por:
        <span class="parrafo">{{ @$ticket->usuario->nombre }}</span>


      </h4>

      <hr>


      <h4 class="sub-titulo">Solicitante: <span class="parrafo">{{ @$ticket->nombre_solicitante }}</span></h4>
      <h4 class="sub-titulo">Contacto: <span class="parrafo">{{ @$ticket->contacto_solicitante }}</span></h4>
    <h4 class="sub-titulo">Cliente: <span class="parrafo">{{ @$ticket->clientes->nombre }}</span></h4>
    <h4 class="sub-titulo">Servicio: <span class="parrafo">{{ @$ticket->servicios->Codigo }}</span></h4>


    <!--<h4 class="sub-titulo">Estación: <span class="parrafo">{{ @$ticket->servicios->estaciones->nombre }}</span></h4>


    <h4 class="sub-titulo">Estación: <span class="parrafo">{{ @$ticket->servicios->estaciones->nombre }}</span></h4> -->
    <h4 class="sub-titulo">Técnico: <span class="parrafo">
      @if ( ($ticket->tecnico_id != null) && (isset($ticket->tecnico->nombre)))
        {{ @$ticket->tecnico->nombre }}
          {{@$ticket->servicios->Latitud}} {{@$ticket->servicios->Longitud}}
                <a class="btn-sm fa fa-globe fa-2x" href="https://www.google.es/maps?q={{@$ticket->servicios->Latitud}},{{@$ticket->servicios->Longitud}}" target=”_blank” title="COORDENADAS"></a>
      @else
        No Asignado
      @endif

    </span></h4>
    <!--<h4 class="sub-titulo">Estación: <span class="parrafo">{{ @$ticket->servicios->estaciones->nombre }}</span></h4>  -->


    <h4 class="sub-titulo">Descripción: <span class="parrafo">{{ @$ticket->descripcion }}</span></h4>
      @if ( $tipo == 3 )
        <hr>
        <h4 class="sub-titulo">Fecha Modificación: <span class="parrafo">{{ @$ticket->updated_at }}</span></h4>
        <h4 class="sub-titulo">Campos Modificados: <span class="parrafo">{{ @$modificacion }}</span></h4>
        <h4 class="sub-titulo">Modificado Por: <span class="parrafo">{{ @$usuario }}</span></h4>
        <h4 class="sub-titulo">Comentario : <span class="parrafo">{{ @$ticket->rvcomentario }}</span></h4>
      @endif

    @if ( $tipo == 2 )
      <hr>
      <div class="titulo2"> Detalle Orden de Trabajo </div>
      @php($ot = $ticket->ticket_ot)
      @php($ot = $ot->first())
      <h4 class="sub-titulo">Observación : <span class="parrafo">{{ @$ot->descripcion }}</span></h4>
      <h4 class="sub-titulo">Trabajos a realizar: </h4>

      @foreach ($ot->ticket_ot_detalle as $fila)
        <h4 class="sub-titulo"> - {{ $fila->nombre }} </h4>
      @endforeach

      <h4 class="sub-titulo">Equipos a utilizar: </h4>

      @foreach ($ot->ticket_ot_equipo as $fila)
        <h4 class="sub-titulo"> - {{ @$fila->cantidad }} {{ @$fila->equipos->marca->nombre }} {{ @$fila->equipos->modelo->nombre }} </h4>
      @endforeach

    @endif


  </div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP.
  </div>
</body>
</html>