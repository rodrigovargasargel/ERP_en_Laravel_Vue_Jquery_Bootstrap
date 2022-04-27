@extends('layouts.app')
@section('title', 'Listado de Proyectos')
@section('content')
<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;}.dataTabless>thead>tr>th{background-color: #2775c8!important;color:white!important;}
.tablita{border-collapse:separate;border-spacing: 10px 5px;}</style>
<!-- 23c6c8 -->
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Listado de Recetas</h2>
		</div>
		<div class="col-lg-3">
            <div class="head-list" style="padding: 10px;">
                <button class="btn btn-success pull-right" onclick="modalFormulario(0)" ><i class="fa fa-plus"></i> <b>Crear Receta</b> </button>
            </div>
		</div>
	</div>

	<hr class="hr-sin-top">

    <div  class="table-responsive">
        <table class="table table-bordered dataTabless">
            <thead>
                <tr>
                    <th class="table-success"> Receta</th>
                    <th class="table-success"> Fecha Creada</th>
                    <th class="table-success"> Ultima Actualización</th>
                    <th class="table-success"> Cant. Equipos  </th>
                    <th class="table-success"> OCs Asociadas </th>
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
                    <h4 class="modal-title" id="myModalLabel"><span class="accion"></span> Receta <span class="title-nro"></span> </h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label" for="nombre">Nombre Receta</label>
                                <input id="nombre" onchange="grabar_formulario()" name="nombre" type="text" placeholder="Nombre de la Receta" class="form-control input-sm">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="control-label" for="nombre">Observaciones</label>
                                <input id="observaciones" onchange="grabar_formulario()" name="observaciones" type="text" placeholder="Observaciones / Comentarios" class="form-control input-sm">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <table class="tablita">
                            <thead>
                                <tr>
                                    <th>Equipo</th>
                                    <th>Cantidad</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody id="equipos_list">

                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <p class="control-label" for="button">&nbsp;</p>
                                <button class="btn btn-primary pull-right" type="button" onclick="agregar_fila()"><i class="fa fa-plus"></i> Agregar equipo</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('recetas.ver_equipos')
@include('recetas.ver_ocs')

@endsection

@section('mijava')

<script type="text/javascript">
    let tabla;
    let filas = 0;
    let receta_id = 0;
    let equipos = {!! json_encode($equipos) !!};

    let recetas = {
        id:0,
        nombre:'',
        observaciones:''
    }

    let detalle = {
        id:'',
        equipo:'',
        cantidad:1
    }

    function cargar_datos(data){
        $('#nombre').val(data.nombre);
        $('#observaciones').val(data.observaciones);
        if (data.detalle) {
            data.detalle.forEach(function(fila){
                agregar_fila(fila);
            });
        }
    }

    function limpiar_datos(){
        $('#equipos_list').html('');
        cargar_datos(recetas);
    }


    $(document).ready(function(){
        tabla = $('.dataTabless').DataTable({
            pageLength: 20,
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[0, "asc"]],
            ajax:  "{{ url('recetas_datatable') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Recetas Teledata'},
                {extend: 'pdf', title: 'Recetas Teledata'},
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
                        { data: 'nombre', name: 'nombre', width: '40% !important' },
                        { data: 'creada', name: 'creada', width: '10% !important'},
                        { data: 'actualizada', name: 'actualizada', width: '10% !important'},
                        { data: 'equipos', name: 'equipos', width: '10% !important'},
                        { data: 'ocs', name: 'ocs', width: '10% !important'},
                        { data: 'opciones', name: 'opciones', width: '20% !important'},
                        ],
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        $(document).on('click', '.ver-ordenes', function() {
            $('#modal-ocs').modal('show');
            // parametros para armar la data table
            var id = $(this).attr('data-receta');
            console.log("id", id);
            var url = "{{ url('receta/ocs') }}/"+id;
            try{
                tablita = $('#tabla-ocs').DataTable({
                    "autoWidth": false,
                    "destroy": true,
                    "paging": true,
                    "searching": true,
                    "processing": true,
                    "serverSide": false,
                    "order": [[0, 'desc']],
                    "ajax": url,
                    "columns": [
                                { data: 'id', name: 'id', width: '8% !important' },
                                { data: 'fecha_oc', name: 'fecha_oc', width: '20% !important'},
                                { data: 'estado_oc', name: 'estado_oc', width: '12% !important'},
                                { data: 'mantenedor_proveedores_id', name: 'mantenedor_proveedores_id', width: '50% !important'},
                                { data: 'opciones', name: 'opciones', width: '10% !important'},
                            ],
                    "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
                });
            } catch (e){
                console.error(e);
            }
        });

        $(document).on('click', '.ver-equipos', function() {
            $('#modal-equipos').modal('show');
            // parametros para armar la data table
            var id = $(this).attr('data-receta');
            console.log("id", id);
            var url = "{{ url('receta/equipos') }}/"+id;
            try{
                tablita = $('#tabla-equipos').DataTable({
                    "autoWidth": false,
                    "destroy": true,
                    "paging": true,
                    "searching": true,
                    "processing": true,
                    "serverSide": false,
                    "order": [[1, 'asc']],
                    "ajax": url,
                    "columns": [
                                { data: 'cantidad', name: 'cantidad', width: '20% !important' },
                                { data: 'productos_id', name: 'productos_id', width: '80% !important'},
                            ],
                    "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
                });
            } catch (e){
                console.error(e);
            }
        });

    });


    function grabar_formulario(){
        let url = `{{ url('/') }}/recetas`;
        let tipo = "POST";
        let accion = "Creado";
        if (receta_id > 0){
            url=`{{ url('/') }}/recetas/${receta_id}`;
            tipo = "PUT";
            accion = "Modificado";
        }

        receta = {
            _method:tipo,
            _token: "{{ csrf_token() }}",
            nombre:$('#nombre').val(),
            observaciones:$('#observaciones').val(),
        }
        console.log("receta",receta);
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: receta,
            success: function(response) {
                console.log("response",response.data);
                receta_id = response.data.id;
                $('.title-nro').html(receta_id);
                bootbox.alert("Receta "+accion);
                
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
        limpiar_datos();
        receta_id = id;
        if (id == 0){
            $('.accion').html("Crear");
        } else {
            $.ajax({
                type: 'GET',
                dataType:'json',
                url:`{{ url('/') }}/recetas/${id}`,

                success:function(datos){
                    receta = {
                        id:datos.data.id,
                        nombre:datos.data.nombre,
                        observaciones:datos.data.observaciones,
                        detalle:datos.data.detalle,
                    }
                    cargar_datos(receta);
                    $('.title-nro').html(datos.nombre);
                }
            });
            $('.accion').html("Editar");
        }
        $('#modalFormulario').modal({show:true, keyboard:false, backdrop:'static'});

    }

    function agregar_fila(data=detalle){
        console.log("data",data)
        filas += 1;
        let tr = document.createElement("tr");
        tr.id = `row_${filas}`;
        let tds = document.createElement("td");
        let td = `<select name="equipo[${filas}]" id="equipo_${filas}" class="form-control equipos"
                    onchange="graba_detalle(${filas})" ><option value="">-Seleccione-</option>`;
                equipos.forEach((item) => {
                    if (item.id == data.productos_id) {
                        td += `<option value="${item.id}" selected>${item.nombre}</option>`;
                    } else {
                        td += `<option value="${item.id}">${item.nombre}</option>`;
                    }
                });
            td += `</select>`;
        tds.innerHTML = td;
        tr.appendChild(tds);
        td = `<input name="cantidad[${filas}]" id="cantidad_${filas}" type="text" value="${data.cantidad}"
            onchange="graba_detalle(${filas})" placeholder="Cantidad" class="form-control input-sm">
            <input type="hidden" id="detalle_${filas}" value="${data.id}">  `;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);           

        td = `<button class="btn btn-primary pull-right" type="button" 
        onclick="eliminar_fila(${filas})"><i class="fa fa-trash"></i> </button>`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);
        document.getElementById("equipos_list").appendChild(tr);

    }


    function graba_detalle(fila){
        let cantidad = $('#cantidad_'+fila).val();
        let equipo = $('#equipo_'+fila).val();
        let detalle = $('#detalle_'+fila).val();
        console.log("detalle", detalle);
        if((equipo != "") && (Number(cantidad) != NaN) && (Number(cantidad) != 0)){
            let url = "{{url('/receta_equipos')}}";
            let tipo = "POST";
            if ((detalle != null) && (detalle != '') && (Number(detalle) > 0)) {
                url=`{{ url('/') }}/receta_equipos/${Number(detalle)}`;
                tipo = "PUT";
            }
            let form = {
                    _token: "{{ csrf_token() }}",
                    _method: tipo,
                    recetas_id:receta_id,
                    equipo: equipo,
                    cantidad: cantidad,
                };
                console.log(form);
            $.ajax({
                url: url,
                type: tipo,
                dataType: "JSON",
                data: form,

                success: function (data) {
                    console.log(data)
                    if((data.data.id != null) && (data.data.id > 0)){
                        $('#detalle_'+fila).val(data.data.id);
                        $("#row_"+fila).css({"background": "#abebc6"});
                    } else {
                        $("#row_"+fila).css({"background": "white"});
                    }
                },
                error: function (data) {
                    console.log(data)
                    $("#row_"+fila).css({"background": "white"});
                }
            });
                
        }
    }


    function eliminar_fila(fila){
        let id = $('#detalle_'+fila).val();
        let token = "{{ csrf_token() }}";

        swal({ 
                title: "¿Seguro(a) que desea eliminar equipo de la receta?", 
                text: ` ${id} `, 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                confirmButtonColor: "#DD6B55 !important;", 
                confirmButtonText: "Eliminar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax(
                    {
                        url: "{{url('receta_equipos')}}/"+id,
                        type: 'DELETE',
                        data: {
                            "id": id,
                            "_token": token,
                        },
                        success: function (data){
                            if((data.data.id != null) && (data.data.id > 0)){
                                console.log("eliminado");
                                $("#row_"+fila).html('');
                            } else {
                                console.log("error");
                            }
                        }
                    });
                }
            }
        );
    };

    
</script>
@stop