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
      .titulo{ max-height:50px; width:100%; background-color:green; padding:1em; text-align:center; color:#000000; }
      .sub-titulo{ color: #263238; }
      .mensaje{ background-color:#F5F5F5; width:100%; padding:1em; }
      .parrafo{ color:#424242; font-weight: normal;}
      .footer{ background-color:#9E9E9E; max-height:50px; min-height: 50px; padding:1em; color:#ffffff; }
      .titulo2{ max-height:50px; width:50%; background-color:green; padding:1em; text-align:center; color:#000; }
  </style>
</head>
<body>
  <div class="titulo">
      {{ $titulo }}
  </div>
  <div class="mensaje">
    <h4 class="sub-titulo"> {{ $msge_email }} </h4>

    <h4 class="sub-titulo">Rendición N°: 
      <span class="parrafo">{{ $rendicion->id }}</span> 
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; |  &nbsp; &nbsp; &nbsp; 
      Fecha: 
      <span class="parrafo">{{ @date("d-m-Y", @strtotime($rendicion->fecha_rendicion)) }}</span>
    </h4>

    <h4 class="sub-titulo">Usuario creador de rendición :
      <span class="parrafo">{{ @$rendicion->usuarios->nombre }} </span>
      &nbsp;&nbsp; |  &nbsp; &nbsp; Area:
      <span class="parrafo">{{ @$rendicion->usuarios->area->nombre }} </span>
    </h4>

    <h4 class="sub-titulo">Monto Recibido:
      <span class="parrafo">{{ @$rendicion->monto_rendido }} </span>
      &nbsp;&nbsp; |  &nbsp; &nbsp; Monto Rendido:
      <span class="parrafo">{{  @$rendicion->monto_rendido }} </span>
    </h4>

    <h4 class="sub-titulo">Observaciones:
      <span class="parrafo">{{ @$rendicion->observaciones }}</span>
    </h4>

    <h4 class="sub-titulo">Link:
      <span class="parrafo">{{ route('rendiciones.index') }}</span>
    </h4>
    <hr>

  </div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP.
  </div>
</body>
</html>