@extends('layouts.app')
@section('title')
    Bodegas
@endsection
@section('content')

    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Mantenedores</a>
                </li>
                <li class="active">
                    <strong>Ubicaciones</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/mantenedores/bodegas_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Lista de Ubicaciones Disponibles</h5>

                    </div>
                    <div class="ibox-content">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Responsable</th>
                                    <th> Tipo</th>
                                    <th>Accion(s)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($consulta as $cont=>$bodega)
                                    <tr>
                                        <td>
                                            {{$bodega->id}}
                                        </td>
                                        <td>
                                            {{$bodega->nombre}}
                                        </td>
                                        <td>
                                            {{$bodega->direccion}}
                                        </td>
                                        <td>
                                            {{$bodega->responsable->nombre}}
                                        </td>
                                        <td>
                                            <?php
                                            if ($bodega->principal==0)
                                                $tipo=" Principal";
                                            if ($bodega->principal==1)
                                                $tipo="Estacion";
                                            if ($bodega->principal==2)
                                                $tipo="Movil";
                                            if ($bodega->principal==3)
                                                $tipo="Otro"
;                                            ?>
                                            {{$tipo}}
                                        </td>
                                        <td>
                                            <a href="{{ url('/mantenedores/bodegas_editar/'.$bodega->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                                           <!-- <a class="delbodega" id="{{$bodega->id}}" href="#" ><i class="text danger fa fa-trash" title="Eliminar Registro "></i></a>-->
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('mijava')
    <script>

        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Bodegas de Teledata'},
                    {extend: 'pdf', title: 'Bodegas de Teledata'},

                    {extend: 'print',
                        customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                        }
                    }
                ]

            });

        });

        $('.delbodega').click(function () { //RV Dice: SWAL para eliminar informes

            var dis=this;

            swal({
                    title: "Estas seguro de eliminar?",
                    text: "no podrás recuperar este registro en el futuro!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Sí, Eliminar no mas!",
                    cancelButtonText: "No, me arrepentí!",
                    closeOnConfirm: false,
                    closeOnCancel: false },
                function (isConfirm) {
                    if (isConfirm) {
                        //console.log('holaa: '+ (dis.name));
                        $.get("/mantenedores/bodegas_eliminar/"+dis.id+"", function (response) {
                            // console.log(response.success)
                            $(dis).closest('tr').remove();
                        });

                        swal("Eliminado!", "Este registro ha sido eliminado.", "success");
                    } else {
                        swal("Cancelado", "Este registro aun sigue vigente :)", "error");
                    }
                });
        });

    </script>
@endsection

