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
    <div class=row>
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
            </tr>
        </thead>
        <tbody>
            <!-- Iterar sobre los estado_tickets -->
            @foreach ($estadoTickets as $estado_ticket)
                <tr>
                    <!-- Primera columna: el estado del ticket -->
                    <td>{{ $estado_ticket }}</td>

                    <!-- Iterar sobre las áreas para rellenar la matriz -->
                    @foreach ($areas as $area)
                        <td>
                            <!-- Verificar si hay datos para esa combinación de estado_ticket y área -->
                            {{ $matriz[$estado_ticket][$area] ?? 0 }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
</div>
</body>
</html>

@endsection