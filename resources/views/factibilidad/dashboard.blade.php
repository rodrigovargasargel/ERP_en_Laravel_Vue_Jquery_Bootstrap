@extends('layouts.app')

@section('content')

        <!DOCTYPE html>
<html>
<head>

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
        <h3><img src="{!! asset('img/logo_ico.png') !!}">  DASHBOARD - {{@Auth::user()->nombre}}</h3>


        <hr>

        <div class="row">

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <th>Estado/MES</th>
                    <th>Ene</th>
                    <th>Feb</th>
                    <th>Mar</th>
                    <th>Abr</th>
                    <th>May</th>
                    <th>Jun</th>
                    <th>Jul</th>
                    <th>Ago</th>
                    <th>Sep</th>
                    <th>Oct</th>
                    <th>Nov</th>
                    </thead>
                    <tbody>
                    @foreach($estados as $estado)
                        <?php $bandera=0; ?>
                        <tr>
                            <td>{{$estado->estado}}</td>
                        @foreach($sql as $index=>$consulta)




                               @if($estado->id==$consulta->estados_id)
                                    <?php
                                    if ($bandera==0){
                                        for ($i=1; $i<$consulta->mes; $i++){
                                            echo '<td></td>';

                                        }
                                        $bandera=1;
                                    }
                                    ?>

                                 <td >{{$consulta->total}} </td>
                               @endif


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
