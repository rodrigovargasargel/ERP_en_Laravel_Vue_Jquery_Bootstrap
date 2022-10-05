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
      .titulo{ max-height:50px; width:100%; background-color:midnightblue; padding:1em; text-align:center; color:#fff; }
      .sub-titulo{ color: #263238; }
      .mensaje{ background-color:#F5F5F5; width:100%; padding:1em; }
      .parrafo{ color:#424242; font-weight: normal;}
      .footer{ background-color:#9E9E9E; max-height:50px; min-height: 50px; padding:1em; color:#ffffff; }
      .titulo2{ max-height:50px; width:50%; background-color:midnightblue; padding:1em; text-align:center; color:#fff; }
      .text-left{text-align: left;}
      .text-right{text-align: right;}
      .text-center{text-align: center;}
      .negrita{font-weight: bold;}
      .bord3s{border: green 1px solid;}
      .borde-abajo{border-bottom: blue 1px solid;}
  </style>
</head>
<body>
  <div class="titulo">
      {{ $titulo }}
  </div>
  <div class="mensaje">
    <h4 class="sub-titulo">Los siguientes documentos de terceros han sido registrados en sistema ERP<span class="parrafo"></span></h4>

    <hr>

    <table class="bord3s" width="100%">
      <tbody>
        <thead>
          <tr>
            <th width="8%" class="bord3s">Tipo</th>
            <th width="8%" class="bord3s">Número</th>
            <th width="10%" class="bord3s">Fecha Emisión</th>
            <th width="10%" class="bord3s">Recepción SII</th>
            <th width="35%" class="bord3s">Proveedor</th>
            <th width="8%" class="bord3s">Total</th>
            <th width="8%" class="bord3s">Considerar</th>
            <th width="8%" class="bord3s">Estado SII</th>
            <th width="5%" class="bord3s">PDF</th>
          </tr>
        </thead>
      </tbody>
      <thead>
        @foreach($documentos as $fila)
          <tr class="borde-abajo">
            <td class="text-left borde-abajo">
              {{ @$fila->tipo_documento }}
            </td>
            <td class="text-left borde-abajo">
              {{ @$fila->nro_documento }}
            </td>
            <td class="text-center borde-abajo">
              {{ @$fila->fecha_emision }} 
            </td>
            <td class="text-center borde-abajo">
              {{ @$fila->recepcion_sii }} 
            </td>
            <td class="text-left borde-abajo">
              {{ @$fila->client_code. "  " .@$fila->client_activity }} 
            </td>
            <td class="text-right borde-abajo">
              {{ number_format(@$fila->monto_total,0,',','.') }} 
            </td>
            <td class="text-right borde-abajo">
              {{ @$fila->considerar == 1 ? "SI" : "NO" }} 
            </td>
            <td class="text-right borde-abajo">
              {{ @$fila->sii_status }} 
            </td>
            <td class="text-right borde-abajo">
              @if (@$fila->urlPDF)
                  <a href="{{ @$fila->urlPDF }}" target=”_blank”  title="VER DOCUMENTO PDF SII"><b>ver</b></a>
              @endif
            </td>
          </tr>
        @endforeach
      </thead>
    </table>
  </div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP.
  </div>
</body>
</html>