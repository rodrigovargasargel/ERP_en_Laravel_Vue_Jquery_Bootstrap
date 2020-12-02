<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Email Teledata ERP</title>
  <style type="text/css">
      body{
        font-family: "Times New Roman", Times, serif;
      }
      h4{
        margin-top: 5px;
        margin-bottom: 5px;
      }
      .titulo{
        max-height:50px;
        width:100%;
        background-color:green;
        padding:1em;
        text-align:center;
        color:#fff;
      }

      .sub-titulo{
        color: #263238;
      }

      .mensaje{
        background-color:#F5F5F5;
        width:100%;
        padding:1em;
      }

      .parrafo{
        color:#424242;
      }

      .footer{
        background-color:#9E9E9E;
        max-height:50px;
        min-height: 50px;
        width:100%;
        padding:1em;
        color:#ffffff;
      }
  </style>
</head>
<body>
  <div class="titulo">
    Solicitud Sin Factibilidad
  </div>
  <div class="mensaje">
    <p> 
      “<b>Estimad@ {{@$factibilidad->nombre}}</b> , le informamos que de acuerdo a la ubicación indicada por usted, lamentablemente por el momento no podemos ofrecerle nuestros servicios.

      Lo invitamos a que visite nuestro sitio web www.teledata.cl para estar al tanto de nuestros avances, mejoras de cobertura y promociones”.
      
    </p>
    
</div>
  <div class="footer">
    E-mail generado de forma automática por el sistema Teledata ERP.
  </div>
</body>
</html>