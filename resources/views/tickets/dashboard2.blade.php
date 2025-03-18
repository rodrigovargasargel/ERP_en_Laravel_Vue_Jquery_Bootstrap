@extends('layouts.app')
@section('title')
    Tickets
@endsection
@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matriz de Tickets</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .dashboard {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .dashboard-item {
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            width: 150px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
        }
        .dashboard-item h2 {
            font-size: 3rem;
            margin: 0;
            color: #333;
        }
        .dashboard-item p {
            font-size: 2rem;
            margin: 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
	<div class="row">
		<div class="col-lg-6">
    <h1>Dashboard de Tickets</h1>
    <hr></hr>
    <div class="dashboard">
        <div class="dashboard-item">
            <h2>{{ $totalTickets }}</h2>
            <p>Total de Tickets</p>
        </div>
        <div class="dashboard-item">
            <h2>{{ $totalCerrados }}</h2>
            <p>Tickets Cerrados</p>
        </div>
        <div class="dashboard-item" style="background-color: #8cdd8f">
            <h2>{{ $totalOtros }}</h2>
            <p>Tickets Abiertos</p>
        </div>
    </div>
    </div>
    </div>

    <div class="row">
    	<div class="col-lg-6">
    <h1>Matriz de Tickets por Área</h1>

    <table>
        <thead>
            <tr>
                <th>Estado Ticket</th>
                <!-- Mostrar los nombres de las áreas como cabeceras de columna -->
                @foreach ($areas as $area)
                    <th>{{ $area }}</th>
                @endforeach
                <th>Totales</th>
            </tr>
        </thead>
        <tbody>
            <!-- Iterar sobre los estado_tickets -->
            @foreach ($estadoTickets as $estado_ticket)
                <tr>
                    <!-- Primera columna: el estado del ticket -->
                    <td>{{ $estado_ticket }}</td>
                    <?php 
                    $total=0;
                    ?>
                    <!-- Iterar sobre las áreas para rellenar la matriz -->
                   @foreach ($areas as $area)
                        <td>
                        <!-- Verificar si hay datos para esa combinación de estado_ticket y área -->
                         <?php 
                        $valor = $matriz[$estado_ticket][$area] ?? 0; 
                        $total += $valor; // Sumamos el valor al total
                         ?>
                        {{ $valor }}
                        </td>
                    @endforeach
                    <!-- Agregamos un <td> para mostrar la suma total al final de la fila -->
                    <td><strong>{{ $total }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<p></p>
<br></br>
<div class="row">
    <div class="col-lg-6">
    <p></p>
    <h2>Filtros  Técnicos </h2>

    <!-- Formulario para seleccionar el técnico -->
    <form method="GET" action="" class="form-control">
        
        <select name="tecnico" id="tecnico" class="form-control" >
            <option value="">-- Seleccionar Técnico --</option>
            @foreach ($tecnicos as $tecnico)
                <option value="{{ $tecnico->id }}" >
                    {{ $tecnico->nombre }}
                </option>
            @endforeach
        </select>
    </form>
</div>
</div>
 
       
<div class="row">
    <div class="col-lg-6">
         <hr></hr>
         <div class=" col-lg-8">   
        <h2 >Matriz de Tickets por Técnico 2024</h2>
        </div>
        <div class="col-lg-4">
        <a href="" class="pull-right"><i class="fa fa-file-excel-o"></i>  Excel</a>
        </div>
     

    <table id="tablaTickets">
        <thead>
            <tr>
                <th>Mes</th>
                <!-- Aquí se generarán dinámicamente las cabeceras de estado -->
            </tr>
        </thead>
        <tbody>
            <!-- Aquí se generarán dinámicamente las filas con los datos -->
        </tbody>
    </table>

</div>
</div>
</body>

</html>
@endsection
@section('mijava')
 <script>
       
            // Detectar cambios en el select de técnico
            $('#tecnico').on('change', function() {
                var tecnico = $(this).val();
                //alert('hola');

                if (tecnico) {
                    // Hacer la llamada AJAX para obtener los datos del técnico seleccionado
                    $.ajax({
                        url: '{{ url("/obtener-datos-tecnico") }}',
                        type: 'GET',
                        data: { tecnico: tecnico },
                        success: function(response) {
                            //alert('exito!');
                            // Limpiar la tabla antes de insertar nuevos datos
                            $('#tablaTickets thead tr').html('<th>Mes</th>');
                            $('#tablaTickets tbody').empty();

                            //console.log(response);

                            // Insertar las cabeceras de los estados
                            $.each(response.estado, function(index, estado) {
                                $('#tablaTickets thead tr').append('<th>' + estado + '</th>');
                            });

                            // Insertar las filas con los meses y los datos
                            $.each(response.mes, function(index, mes) {
                                var fila = '<tr><td>' + mes + '</td>';

                                // Agregar las columnas para cada estado
                                $.each(response.estado, function(i, estado) {
                                    var cantidad = response.matriz[mes] && response.matriz[mes][estado] ? response.matriz[mes][estado] : 0;
                                    fila += '<td>' + cantidad + '</td>';
                                });

                                fila += '</tr>';
                                $('#tablaTickets tbody').append(fila);
                            });
                        },
                        error: function(xhr) {
                            //alert('fracaso!');
                            console.log(xhr.responseText);
                        }
                    });
                } else {
                    // Si no se selecciona un técnico, limpiar la tabla
                    $('#tablaTickets thead tr').html('<th>Mes</th>');
                    $('#tablaTickets tbody').empty();
                }
            });
        
    </script>





 @endsection   