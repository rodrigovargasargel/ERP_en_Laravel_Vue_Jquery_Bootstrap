@extends('layouts.app')
@section('title')
    Servicios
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
                    <a>Servicios</a>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">
            <div class="head-list" style="padding: 10px;">
                <a href="{{ route('servicios.create') }}" class="btn btn-info pull-right"><i class="fa fa-plus"></i> Nuevo Registro </a>
            </div>
        </div>
    </div>
    @include('servicios.modales.asignarTecnico')
    @include('servicios.modales.modal_EditarTarea')
    @include('servicios.show')
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-title">
                        <h5>Lista de Servicios</h5>
                    </div>
                    <div class="ibox-content">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover dataTables-example" >
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Cliente</th>
                                    <th>Código</th>
                                    <th>Direccion</th>
                                    <th>Detalle</th>
                                    <th>Compromiso Instalación</th>
                                    <th>Estado</th>
                                    <th>Accion(s)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($servicios as $row)
                                    <tr>
                                        <td>
                                            {{ $row->Id }}
                                        </td>
                                        <td>
                                            {{ @$row->clientes->nombre }}
                                        </td>
                                        <td>
                                            {{ $row->Codigo }}
                                        </td>
                                        <td>
                                            {{ $row->Direccion }}
                                        </td>
                                        <td>
                                            {{ $row->Descripcion }}
                                        </td>
                                        <td>
                                            {{ $row->FechaComprometidaInstalacion }}
                                        </td>
                                        <td>
                                            {{ $row->estado_servicios->nombre }}
                                        </td>
                                        <td>
                                          @if ($row->EstatusServicio == 8)    
                                            <a class="btn-primary fa fa-gear asignar-tecnico" title="Asignar a un Técnico"
                                                cli="{{$row->clientes->nombre}}" cod="{{$row->Codigo}}" tec="{{$row->IdUsuarioAsignado}}" serv="{{$row->Id}}"
                                                ></a>
                                            <span><bold>||</bold></span>
                                          @endif
                                            
                                          @if ($row->EstatusServicio == 8)
                                            <a class="btn-success fa fa-check activar" title="Activar"
                                                cli="{{$row->clientes->nombre}}" cod="{{$row->Codigo}}" serv="{{$row->Id}}" ip="{{$row->InstaladoPor}}"
                                                fi="{{is_null($row->FechaInstalacion) ? '' : @\DateTime::createFromFormat('Y-m-d', $row->FechaInstalacion)->format('d-m-Y')}}" 
                                                ppt="{{$row->UsuarioPppoeTeorico}}" upp="{{$row->UsuarioPppoe}}" st="{{$row->SenalTeorica}}" sf="{{$row->SenalFinal}}"
                                                pe="{{$row->PosibleEstacion}}" ef="{{$row->EstacionFinal}}" est="{{$row->EstatusServicio}}" com="{{$row->Comentario}}"
                                                ></a>
                                            <span><bold>||</bold></span>                                            

                                          @endif
                                            <a class="fa fa-eye ver-servicio" title="Ver detalle" cli="{{$row->clientes->nombre}}" cod="{{$row->Codigo}}" serv="{{$row->Id}}"></a>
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
<script src="{!! asset('js/plugins/datapicker/bootstrap-datepicker.js') !!}"></script>
    <script>
        $(document).ready(function(){
            $('.dataTables-example').DataTable({
                pageLength: 25,
                responsive: true,
                order: [[ 0, "desc" ]],
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [

                    {extend: 'excel', title: 'Servicios'},
                    {extend: 'pdf', title: 'Servicios'},
                    {extend: 'print',
                        customize: function (win){
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');

                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                        }
                    }
                ],
                language: {url: 'json/lenguaje_tata_table.json'},
            });
        });
        
        //ver los contactos del cliente
        $(document).on('click', '.asignar-tecnico', function() {
            $('#agregarTecnico').modal('show');
            let tech = $(this).attr('tec');
            $("#IdUsuarioAsignado").val(tech).change();
            $('.clientito').html("Cliente: " + $(this).attr('cli'));
            $('.codiguito').html("Código servicio: " + $(this).attr('cod'));
            $('.id-serv').val($(this).attr('serv'));
        });

        $('body').on('click', '#grabarTecnico', function() {
            let id = $('.id-serv').val();
            let url = "{{ url('/servicios') }}/"+id
            let csrf_token = "{{ csrf_token() }}";
            var form = {
                _method: "PATCH",
                _token: csrf_token,
                IdUsuarioAsignado: $('#IdUsuarioAsignado').val()
            };
            
            $.ajax({
                url: url,
                type: 'PATCH',
                data: form,
                success: function(response) {
                    var data = JSON.parse(response)
                    if (( data.estado != null) && (data.estado == "OK")) {
                        $('#agregarTecnico').modal('hide');
                        bootbox.alert('Tecnico ( '+ data.cliente +' ) asignado correctamente . E-mail enviado a ' + data.email);
                        location.reload();
                    } else {
                        bootbox.alert('Ha ocurrido un error :-(  No se asignó el Técnico');
                    }
                },
                error:function (jqXHR, exception) {
                    let errores = "";
                    obj = jqXHR.responseJSON.errors;
                    Object.keys(obj).forEach(function(key) {
                      errores += obj[key];
                    })
                    bootbox.alert('Ha ocurrido un error :-( '+ errores );
                }
            });
        });

        //Activar servicio
        $(document).on('click', '.activar', function() {
            $('#modalTarea').modal('show');
            $('#Id').val($(this).attr('serv'));
            $('.Codigo').html("Código servicio: " + $(this).attr('cod') + "<br> Cliente: " + $(this).attr('cli'));
            $('#FechaInstalacion').val($(this).attr('fi'));
            $('#InstaladoPor').val($(this).attr('ip')).change();
            $('#UsuarioPppoeTeorico').val($(this).attr('ppt'));
            if ($(this).attr('upp') != "") {
                $('#UsuarioPppoe').val($(this).attr('upp'));
            } else {
                $('#UsuarioPppoe').val("@teledata");
            }
            $('#SenalTeorica').val($(this).attr('st'));
            $('#SenalFinal').val($(this).attr('sf'));
            $('#PosibleEstacion').val($(this).attr('pe'));
            $('#EstacionFinal').val($(this).attr('ef')).change();
            $('#Estatus').val($(this).attr('est')).change();
            $('#Comentario').val($(this).attr('com'));
        });

        $('body').on('click', '#guardarTarea', function() {
            let id = $('#Id').val();
            let url = "{{ url('/servicios') }}/"+id
            let csrf_token = "{{ csrf_token() }}";
            var form = {
                _method: "PATCH",
                _token: csrf_token,
                FechaInstalacion: $('#FechaInstalacion').val(),
                actualizaFecha: $('#actualizaFecha').val(),
                InstaladoPor: $('#InstaladoPor').val(),
                UsuarioPppoe: $('#UsuarioPppoe').val(),
                SenalFinal: $('#SenalFinal').val(),
                EstacionFinal: $('#EstacionFinal').val(),
                EstatusServicio: $('#Estatus').val(),
                Comentario: $('#Comentario').val()
            };
            
            $.ajax({
                url: url,
                type: 'PATCH',
                data: form,
                success: function(response) {
                    var data = JSON.parse(response)
                    if (( data.estado != null) && (data.estado == "OK")) {
                        $('#modalTarea').modal('hide');
                        bootbox.alert('Servicio ( '+ data.codigo +' ) actualizado correctamente . E-mail enviado a ' + data.email);
                        location.reload();
                    } else {
                        bootbox.alert('Ha ocurrido un error :-( '+ data.errors );
                    }
                },
                error:function (jqXHR, exception) {
                    let errores = "";
                    obj = jqXHR.responseJSON.errors;
                    Object.keys(obj).forEach(function(key) {
                      errores += obj[key];
                    })
                    bootbox.alert('Ha ocurrido un error :-( '+ errores );
                }
            });
        });

        
        // Ver servicio
        $(document).on('click', '.ver-servicio', function() {
            $('#modalServicio').modal('show');
            let id = $(this).attr('serv');
            $('.titulito').html("Código servicio: " + $(this).attr('cod') + "<br> Cliente: " + $(this).attr('cli'));
            let url = "{{ url('/servicios') }}/"+id
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                    Object.keys(data).forEach(key => $('.'+key).html(data[key]))
                    Object.keys(data).forEach(key => console.log(key, data[key]))
                },
                error:function (jqXHR, exception) {
                    bootbox.alert('Error al traer los datos' );
                }
            });
        });


        $('body').on('focus', ".date", function() {
            $('.date').datepicker({
                format: "dd-mm-yyyy",
                weekStart: 1,
                todayBtn: "linked",
                autoclose: true,
                todayHighlight: true,
                language: 'es'
            });
        });

    </script>

@endsection

