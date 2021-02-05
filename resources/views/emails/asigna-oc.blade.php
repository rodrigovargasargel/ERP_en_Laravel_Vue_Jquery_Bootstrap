<?php use \App\Models\OrdenesCompra;  ?>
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
      .titulo{ max-height:50px; width:100%; background-color:green; padding:1em; text-align:center; color:#fff; }
      .sub-titulo{ color: #263238; }
      .mensaje{ background-color:#F5F5F5; width:100%; padding:1em; }
      .parrafo{ color:#424242; font-weight: normal;}
      .footer{ background-color:#9E9E9E; max-height:50px; min-height: 50px; padding:1em; color:#ffffff; }
      .titulo2{ max-height:50px; width:50%; background-color:green; padding:1em; text-align:center; color:#fff; }
      .text-left{text-align: left;}
      .text-right{text-align: right;}
      .text-center{text-align: center;}
  </style>
</head>
<body>
  <div class="titulo">
      {{ $titulo }}
  </div>
  <div class="mensaje">
    @if ( $tipo == OrdenesCompra::STATUS_CREADA )
        <h4 class="sub-titulo">Se ha generado la Orden de Compra N° {{ $oc->id }}, favor revisar para aprobar o rechazar<span class="parrafo"></span></h4>
    @endif

    @if ( ($tipo == OrdenesCompra::STATUS_RECHAZADA) || ($tipo == OrdenesCompra::STATUS_RECHAZO1) || ($tipo == OrdenesCompra::STATUS_RECHAZO2) )
        <h4 class="sub-titulo">Se ha rechazado la Orden de Compra N° {{ $oc->id }} <span class="parrafo"></span></h4>
    @endif

    @if ( ($tipo == OrdenesCompra::STATUS_APROBADA) || ($tipo == OrdenesCompra::STATUS_APROBADA1) || ($tipo == OrdenesCompra::STATUS_APROBADA2) )
        <h4 class="sub-titulo">Se ha aprobado la Orden de Compra N° {{ $oc->id }} <span class="parrafo"></span></h4>
    @endif

    <h4 class="sub-titulo">Orden de Compra N°: 
      <span class="parrafo">{{ $oc->id }}</span> 
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp; 
      Estado: 
      <span class="parrafo">{{ @$oc->statusName() }}</span>
    </h4>

    <h4 class="sub-titulo">Usuario creador de Orden de Compra :
      <span class="parrafo">{{ @$oc->usuario_creador->nombre }} </span>
      &nbsp;&nbsp; |  &nbsp; &nbsp; Area:
      <span class="parrafo">{{ @$oc->usuario_creador->area->nombre }} </span>
    </h4>

    <h4 class="sub-titulo">Fecha Creación:
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($oc->fecha_oc )) }} </span>
      &nbsp;&nbsp; |  &nbsp; &nbsp; Condiciones de Compra:
      <span class="parrafo">{{ @$oc->condiciones->nombre }} </span>
    </h4>

    @if(@$oc->aprobacion1 != null)
      <h4 class="sub-titulo">Usuario aprobador(a) Finanzas :
        <span class="parrafo">{{ @$oc->usuario_aprueba1->nombre }} </span>
        &nbsp;&nbsp; |  &nbsp; &nbsp; Area:
        <span class="parrafo">{{ @$oc->usuario_aprueba1->area->nombre }} </span>
      </h4>
    @endif

    @if(@$oc->fecha_aprobacion1 != null)
      <h4 class="sub-titulo">Fecha aprobación Finanzas :
        <span class="parrafo">{{ @date("d-m-Y", @strtotime($oc->fecha_aprobacion1)) }} </span>
      </h4>
    @endif

    @if(@$oc->aprobacion2 != null)
      <h4 class="sub-titulo">Usuario aprobador(a) Gerencia :
        <span class="parrafo">{{ @$oc->usuario_aprueba2->nombre }} </span>
        &nbsp;&nbsp; |  &nbsp; &nbsp; Area:
        <span class="parrafo">{{ @$oc->usuario_aprueba2->area->nombre }} </span>
      </h4>
    @endif

    @if(@$oc->fecha_aprobacion2 != null)
      <h4 class="sub-titulo">Fecha aprobación Gerencia :
        <span class="parrafo">{{ @date("d-m-Y", @strtotime($oc->fecha_aprobacion2)) }} </span>
      </h4>
    @endif

    <h4 class="sub-titulo">Proveedor:
      <span class="parrafo">{{ @$oc->proveedores->nombre }}</span>
    </h4>

    <h4 class="sub-titulo">Observaciones:
      <span class="parrafo">{{ @$oc->observaciones }}</span>
    </h4>

    <h4 class="sub-titulo">Link:
      <span class="parrafo">{{ route('ocs.index') }}</span>
    </h4>

    <hr>

    @php ($cont = 0)
    @php ($neto = 0)
    @php ($desc = 0)
    <h4 class="sub-titulo">Equipos / materiales solicitados en OC: </h4>

    <table class="bord3s sin-top" width="100%">
        <tbody>
          <thead>
            <tr>
              <th width="10%" class="borde-abajo">Código</th>
              <th width="5%" class="borde-abajo">Cant</th>
              <th width="55%" class="borde-abajo">Descripción</th>
              <th width="10%" class="borde-abajo">Neto Unit</th>
              <th width="10%" class="borde-abajo">Desc.</th>
              <th width="10%" class="borde-abajo">Neto Total</th>
            </tr>
          </thead>
        </tbody>
        <thead>
          @foreach($oc->oc_detalle as $fila)
            <tr>
              <td class="bord3s">
                {{ @$fila->productos->codigo_barra }}
              </td>
              <td class="bord3s text-right">
                {{ @$fila->cantidad }} 
              </td>
              <td class="bord3s">
                {{ @$fila->productos->descripcion. " " . @$fila->productos->marca->nombre . " " . @$fila->productos->modelo->nombre . " " . $fila->producto_nombre}} 
              </td>
              <td class="bord3s text-right">
                {{ number_format(@$fila->precio_unit,0,',','.') }} 
              </td>
              <td class="bord3s text-right">
                {{ number_format(@$fila->descuento_valor ,0,',','.') }} 
              </td>

              <td class="bord3s text-right">  
                {{ number_format(@$fila->total,0,',','.') }} 
              </td>
            </tr>
            @php ($cont++)
            @php ($neto += @$fila->total)
            @php ($desc += @$fila->descuento_valor)
          @endforeach

          @for($x = $cont; $x < 5; $x++)
            <tr>
              <td class="bord3s"> &nbsp; </td>
              <td class="bord3s text-right"> &nbsp; </td>
              <td class="bord3s"> &nbsp; </td>
              <td class="bord3s text-right"> &nbsp; </td>
              <td class="bord3s text-right"> &nbsp; </td>
              <td class="bord3s text-right">&nbsp; </td>
            </tr>
          @endfor

          <tr><td colspan="3"></td><td colspan="2" class="text-right bord3s"> Descuento</td><td class="text-right bord3s"> {{ number_format($desc,0,',','.') }} </td></tr>
          <tr><td colspan="3"></td><td colspan="2" class="text-right bord3s"> Neto</td><td class="text-right bord3s"> {{ number_format($neto,0,',','.') }} </td></tr>
          <tr><td colspan="3"></td><td colspan="2" class="text-right bord3s"> IVA</td><td class="text-right bord3s"> {{ number_format($neto * 0.19,0,',','.')  }} </td></tr>
          <tr><td colspan="3"></td><td colspan="2" class="text-right bord3s"> Total</td><td class="text-right bord3s"> {{ number_format($neto * 1.19,0,',','.') }} </td></tr>
        </thead>
      </table>



  </div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP.
  </div>
</body>
</html>