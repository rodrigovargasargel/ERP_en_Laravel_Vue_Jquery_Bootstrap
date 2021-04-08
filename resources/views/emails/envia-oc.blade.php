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
      Envío de Orden de Compra Nro. {{ @$oc->id }}
  </div>
  <div class="mensaje">

    <h4 class="sub-titulo">Sres.:
      <span class="parrafo">{{ @$oc->proveedores->nombre }}</span>
    </h4>

    <h4 class="sub-titulo">Adjunto encontrará Orden de Compra Nro.
        {{ @$oc->id }}
    </h4>

    <h4 class="sub-titulo">Esperamos una buena recepción de la Orden de Compra. Cualquier consulta contactar a {{ @$oc->usuario_creador->nombre }} - {{@$oc->usuario_creador->email}}
    </h4>

  </div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP. No responder a este correo
  </div>
</body>
</html>