@extends('layouts.app')
@section('title')
    Compras
@endsection
@section('content')

    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2><img src="{!! asset('img/logo_ico.png') !!}"> Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="index.html">Home</a>
                </li>
                <li>
                    <a>Inventarios</a>
                </li>
                <li class="active">
                    <strong>Compras</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ url('/inventarios/compras_nuevo') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Lista de Compras Efectuadas</h5>

                    </div>
                    <div class="ibox-content">


                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Nro. Documento</th>
                                    <th>Tipo Documento</th>
                                    <th>Fecha Compra</th>
                                    <th>Fecha Venc.</th>
                                    <th>Proveedor</th>
                                    <th>Centro Costo</th>
                                    <th>Bodega Destino</th>
                                    <th>Monto Neto</th>
                                    <th>Estado</th>
                                    <th>Accion(s)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($consulta as $compra)
                                    <tr>
                                        <td>
                                            {{$compra->id}}
                                        </td>
                                        <td>
                                            {{$compra->numero_documento}}
                                        </td>
                                        <td>
                                            {{$compra->tipo_documento->nombre}}
                                        </td>
                                        <td>
                                            {{$compra->fecha_emision}}
                                        </td>
                                        <td>
                                            {{$compra->fecha_vencimiento}}
                                        </td>
                                        <td>
                                            {{$compra->proveedor->nombre}}
                                        </td>
                                        <td>
                                            @if($compra->centro_costo != null)
                                            {{$compra->centro_costo->nombre}}
                                            @endif
                                        </td>
                                        <td>
                                            {{$compra->bodega->nombre}}
                                        </td>
                                        <td>
                                            {{$compra->total_documento}}
                                        </td>
                                        <td>
                                            @if($compra->estado != null)
                                            {{$compra->estado->nombre}}
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('/inventarios/compras_editar/'.$compra->id) }}" ><i class="fa fa-edit" title="Editar Registro"></i></a> ||
                                           <!-- <a class="del" id="{{$compra->id}}" href="#" ><i class=" text-danger fa fa-trash" title="Eliminar Registro "></i></a> ||-->
                                            @if($compra->estado_id ==1)
                                                <a href="{{ url('/inventarios/compras_detalle_nuevo/'.$compra->id) }}" ><i class="fa fa-fast-forward" title="Editar Registro"></i></a>
                                            @endif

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
                pageLength: 25,
                responsive: true,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Compras de Productos e Insumos  de Teledata'},
                    {extend: 'pdf', title: 'Compras Productos e Insumos de Teledata'},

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

        $('.del').click(function () { //RV Dice: SWAL para eliminar informes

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
                        $.get("/mantenedores/compras_eliminar/"+dis.id+"", function  (response) {

                            exito=response.Success;
                        });

                        swal("Eliminado!", "Este registro ha sido eliminado.", "success");
                        $(dis).closest('tr').remove();

                    } else {
                        swal("Cancelado", "Este registro aun sigue vigente :)", "error");
                    }
                });
        });

    </script>
@endsection
