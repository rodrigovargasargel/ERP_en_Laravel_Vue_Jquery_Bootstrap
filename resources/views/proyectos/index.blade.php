@extends('layouts.app')
@section('title', 'Listado de Proyectos')
@section('content')
<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;} .dataTabless>thead>tr>th{background-color: #2775c8!important;color:white!important;}</style>
<!-- 23c6c8 -->
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Listado de Proyectos</h2>
		</div>
		<div class="col-lg-3">
            <div class="head-list" style="padding: 10px;">
                <button class="btn btn-success pull-right" onclick="modalFormulario(0)" ><i class="fa fa-plus"></i> <b>Crear Proyecto</b> </button>
            </div>
		</div>
	</div>

	<hr class="hr-sin-top">

    <div  class="table-responsive">
        <table class="table table-bordered dataTabless">
            <thead>
                <tr>
                    <th class="table-success"> Nombre</th>
                    <th class="table-success"> Latitud  </th>
                    <th class="table-success"> Longitud </th>
                    <th class="table-success"> Bodega Asociada </th>
                    <th class="table-success"> Ordenes Asociadas</th>
                    <th class="table-success"> Opciones </th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
	<p class="text-center text-primary"><small> -- . -- </small></p>
</div>

<!-- formulario -->
<div class="container-fluid">
    <div id="modalFormulario" class="modal fade" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel"><span class="accion"></span> Proyecto <span class="title-nro"></span> </h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label" for="nombre">Nombre Proyecto</label>
                                <input id="nombre" name="nombre" type="text" placeholder="Nombre del Proyecto" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="nombre">Latitud</label>
                                <input id="latitud" name="latitud" type="text" placeholder="Latitud" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label" for="nombre">Longitud</label>
                                <input id="longitud" name="longitud" type="text" placeholder="Longitud" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label" for="nombre">Bodega Asociada</label>
                                <select name="bodega" id="bodega" class="form-control">
                                    <option value="">-Seleccione-</option>
                                    @foreach($bodegas as $bodega )
                                        <option value="{{$bodega->id}}">{{$bodega->nombre}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <p class="control-label" for="button">&nbsp;</p>
                                <button class="btn btn-primary pull-right" type="button" onclick="grabar_formulario()"><i class="fa fa-save"></i> <span class="accion"></span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('mijava')

<script type="text/javascript">
    let tabla;

    let proyecto = {
        id:0,
        nombre:'',
        latitud:'',
        longitud:'',
        bodega:'',
    }

    function cargar_datos(proyecto){
        $('#nombre').val(proyecto.nombre);
        $('#latitud').val(proyecto.latitud);
        $('#longitud').val(proyecto.longitud);
        $('#bodega').val(proyecto.bodega);
        $('#bodega').trigger('change');
    }

    function limpiar_datos(){
        proyecto = {
            id:0,
            nombre:'',
            latitud:'',
            longitud:'',
            bodega:'',
        }
        this.cargar_datos(proyecto);
    }


    $(document).ready(function(){
        tabla = $('.dataTabless').DataTable({
            pageLength: 20,
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[0, "asc"]],
            ajax:  "{{ url('proyectos_datatable') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Proyectos Teledata'},
                {extend: 'pdf', title: 'Proyectos Teledata'},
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

            columns: [
                        { data: 'nombre', name: 'nombre', width: '30% !important' },
                        { data: 'latitud', name: 'latitud', width: '7% !important'},
                        { data: 'longitud', name: 'longitud', width: '7% !important'},
                        { data: 'bodega', name: 'bodega', width: '20% !important'},
                        { data: 'ordenes', name: 'ordenes', width: '16% !important'},
                        { data: 'opciones', name: 'opciones', width: '20% !important'},
                        ],
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });
    });


    function grabar_formulario(){
        let id = Number(proyecto.id);
        let url = `{{ url('/') }}/proyectos`;
        let tipo = "POST";
        let accion = "Creado";
        if (id > 0){
            url=`{{ url('/') }}/proyectos/${id}`;
            tipo = "PUT";
            accion = "Modificado";
        }

        proyecto = {
            _method:tipo,
            _token: "{{ csrf_token() }}",
            nombre:$('#nombre').val(),
            latitud:$('#latitud').val(),
            longitud:$('#longitud').val(),
            bodega:$('#bodega option:selected').val(),
        }
        console.log("proyecto",proyecto);
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: proyecto,
            success: function(response) {
                console.log("response",response.data);
                $('#modalFormulario').modal('hide');
                bootbox.alert("Proyecto "+accion);
                tabla.ajax.reload();
            },
            error:function (jqXHR, exception) {
                console.log(jqXHR);
                obj = jqXHR.responseJSON.errors;
                Object.keys(obj).forEach(function(key) {
                    errores += obj[key];
                });
                bootbox.alert('Ha ocurrido un error '+ errores );
            }
        });

    }


    function modalFormulario(id) {
        this.limpiar_datos();

        if (id == 0){
            $('.accion').html("Crear");
        } else {
            $.ajax({
                type: 'GET',
                dataType:'json',
                url:`{{ url('/') }}/proyectos/${id}`,

                success:function(datos){
                    proyecto = {
                        id:datos.data.id,
                        nombre:datos.data.nombre,
                        latitud:datos.data.latitud,
                        longitud:datos.data.longitud,
                        bodega:datos.data.bodega,
                    }
                    cargar_datos(proyecto);
                    $('.title-nro').html(datos.nombre);
                }

            });
            $('.accion').html("Editar");
        }
        $('#modalFormulario').modal('show');

    }
</script>
@stop