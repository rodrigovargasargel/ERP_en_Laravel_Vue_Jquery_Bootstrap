@extends('layouts.app')
@section('title', 'Rendiciones')
@section('content')
<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;} .modal-lg{width: 85% !important;}
                        .dataTabless>thead>tr>th{background-color: #2775c8!important;color:white!important;}
                        .tablita{border-collapse:separate;border-spacing: 10px 5px;} .lightbox{min-width: 10px; min-height: 10px;}
                        .bordered-blue{border: #2775c8 2px solid}
                        .arrow,.step .circle{width:25px;height:25px;display:flex}.arrow,.flowchart,.step{display:flex}*{box-sizing:border-box;font-family:Arial,sans-serif}.flowchart{justify-content:center;align-items:center;flex-wrap:wrap;}.step{flex-direction:column;align-items:center;margin:5px}.step .circle{border-radius:50%;background-color:#17a2b8;color:#fff;justify-content:center;align-items:center;font-weight:700;font-size:20px;margin-bottom:10px}.arrow:after,.arrow:before{content:"";display:block;position:absolute;top:50%;transform:translate(-50%,-50%)}.step .labels{font-size:16px;text-align:center;width:90px;background-color:#28a745;color:#fff;}.arrow{justify-content:center;align-items:center;position:relative}.arrow:before{width:20px;height:2px;background-color:#555;left:50%}.arrow:after{width:0;height:0;border-top:10px solid transparent;border-bottom:10px solid transparent;border-left:10px solid #555;left:100%}.arrow.first:before{left:90%}.arrow.last:after{display:none}
</style>
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-4">
			<h2 class="text-center">Listado de Rendiciones</h2>
		</div>
		<div class="col-lg-8">
            <div class="flowchart">
                <div class="step">
                    <div class="circle">1</div>
                    <div class="labels" title="Click en + Nueva Rendición para crear">Crear</div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <div class="circle">2</div>
                    <div class="labels" title="Click en Botón de envío de columna Estado">Enviar</div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <div class="circle">3</div>
                    <div class="labels" title="Aparecerá el Nombre de Aprobador(a) si está OK">Vo.Bo. 1</div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <div class="circle">4</div>
                    <div class="labels" title="Aparecerá Aprobador(a) de Finanzas si está OK">Vo.Bo. 2</div>
                </div>
                <div class="arrow"></div>
                <div class="step">
                    <div class="circle">5</div>
                    <div class="labels" title="Aparecerá la fecha en columna Fecha Pago">Pago</div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3">
            <div class="head-list" style="padding: 10px;">
                <button class="btn btn-success pull-right" onclick="modalFormulario(0)" ><i class="fa fa-plus"></i> <b>Nueva Rendición</b> </button>
            </div>
		</div>
        <div class="col-lg-2">
            <form method="post" id="form-fotos" enctype="multipart">
                {{ csrf_field() }}
            </form>
        </div>
	</div>

	<hr class="hr-sin-top">

	

    <!-- formulario -->
    <div class="container-fluid">
        @include('layouts.message')
        @include('rendiciones.modal_detalle')
        @include('rendiciones.modal_ots')
        
        <div id="modalFormulario" class="modal fade" role="dialog" style="z-index:999;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel"><span class="accion"></span> Rendición ***<span class="title-nro"></span> </h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label"> Usuario: </label>
                                    <select class="selectpicker form-control" name="usuario" id="usuario" data-live-search="true" >
                                        <option value="">-Digite y Seleccione-</option>
                                        @foreach($usuarios as $row)
                                            <option value="{{$row->id}}" >{{$row->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label> Fecha Rendición </label>
                                    <input id="fecha" name="fecha" type="date" class="form-control input-sm">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label" for="recibido"> Fondo por Rendir </label>
                                    <input id="recibido" name="recibido" type="text" placeholder="Valor Recibido" class="form-control input-sm">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="observaciones"> Observaciones </label>
                                    <input id="observaciones" name="observaciones" type="text" placeholder="Observaciones" class="form-control input-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <p class="control-label" for="button">&nbsp;</p>
                                    <button class="btn btn-primary pull-right" type="button" onclick="grabar_formulario()"><i class="fa fa-save" onclick="grabar_formulario()"></i> <span class="evento" onclick="grabar_formulario()">Grabar</span> Encabezado </button>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group pAddDetalle">
                                    <p class="control-label " for="button">Debe Grabar el encabezado para mostrar la opción de agregar detalle a la Rendición...</p>
                                </div>
                                <div class="bg-info" id="visor"> </div>

                                <div class="form-group btnAddDetalle col-md-5">
                                    <label class="control-label " for="ots"> OTs relacionadas ( separar por comas , ) &nbsp; <i class="fa fa-eye fa-2x ver-ots" aria-hidden="true" title="VER MIS OTs"></i> </label>
                                    <input id="ots" name="ots" type="text" placeholder="ots relacionadas" class="form-control input-sm">
                                </div>

                                <div class="form-group btnAddDetalle col-md-5" style="display:none">
                                    <label class="control-label " for="img_rendicion"> Comprobantes de la rendición </label>
                                    <input name="img_rendicion" id="img_rendicion" type="file" value="" multiple
                                        onchange="carga_img_rendicion(this)"  class="form-control input-sm">

                                    <form method="post" id="form-images" enctype="multipart">
                                        {{ csrf_field() }}
                                    </form>
                                </div>

                                <div class="form-group btnAddDetalle col-md-1">
                                    <span id="cantidad_imagenes"></span> 
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <p class="control-label" for="button">&nbsp;</p>
                                    <button class="btn btn-primary pull-right btnAddDetalle" type="button" onclick="agregar_fila()"><i class="fa fa-plus" onclick="agregar_fila()"></i> Agregar detalle </button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <table class="tablita">
                                <thead>
                                    <tr>
                                        <th width="10%">*Tipo</th>
                                        <th width="10%">OTs relacionadas</th>
                                        <th width="10%">Proyecto</th>
                                        <th width="10%">Tipo Comprob.</th>
                                        <th width="10%">*Nro. Comprobante</th>
                                        <th width="10%">*Fecha</th>
                                        <th width="15%">Descripción</th>
                                        <th width="7%">*Valor</th>
                                        <th width="6%"></th>
                                        <th width="7%">Archivo</th>
                                        <th width="5%">Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody id="detalle_list">

                                </tbody>
                            </table>
                        </div>

                        
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div  class="table-responsive">
        <table class="table table-bordered dataTabless">
            <thead>
                <tr>
                    <th class="table-success" width="5%"> ID  </th>
                    <th class="table-success" width="7%"> Fecha  </th>
                    <th class="table-success" width="13%"> Usuario </th>
                    <th class="table-success" width="6%"> Monto Recibido </th>
                    <th class="table-success" width="7%"> Monto Rendido </th>
                    <th class="table-success" width="18%"> Observaciones </th>
                    <th class="table-success" width="8%"> Estado</th>
                    <th class="table-success" width="12%"> Vo. Bo. 1 </th>
                    <th class="table-success" width="12%"> Vo. Bo. Finanzas</th>
                    <th class="table-success" width="7%"> Fecha Pago </th>
                    <th class="table-success" width="5%"> Editar </th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
	<p class="text-center text-primary"><small> -- . -- </small></p>
</div>

@endsection

@section('mijava')

<script type="text/javascript">
    let filas = 0;
    let rendicion_id = 0;
    let tipos = {!! json_encode($tipos) !!};
    let proyectos = {!! json_encode($proyectos) !!};
    let tipo_comprobantes = ['boleta', 'factura', 'vale']
    let tabla_datos = null;
    let rendicion = {
        id:0,
        fecha:'',
        usuario:'',
        recibido:0,
        estado:0,
        observaciones:''
    }

    let detalle = {
        id:0,
        tipo:'',
        ots_rendicion:'',
        proyectos_id:'',
        tipo_comprob:'',
        comprobante:'',
        fecha:'',
        descripcion:'',
        valor:0,
        archivo:'',
    }


    function cargar_datos(data){
        $('#fecha').val(data.fecha);
        $('#usuario').val(data.usuario);
        $('#usuario').trigger('change');

        $('#recibido').val(data.recibido);
        
        $('#estado').val(data.estado);
        $('#observaciones').val(data.observaciones);
        console.log("data",data);
        document.getElementById("detalle_list").innerHTML = "";
        if (data.detalle != null) {
            data.detalle.forEach(function(fila){
                //console.log("filas", fila)
                agregar_fila(fila);
            });
        } else {
            console.log("no detalle data")
        }
        if (data.comprobantes != null) {
            let  my_html = '<div class="card-group">';
            data.comprobantes.forEach(function(fila){
                my_html += '<div class="card"><div class="col-md-1">' + crear_html_archivo(fila.archivo) + '</div></div>';
            });
            my_html += '</div>';
            $('#cantidad_imagenes').html(my_html)
        } else {
            $('#cantidad_imagenes').html("sin comprobantes")
        }
        if (data.ots != null) {
            let my_html = ""
            data.ots.forEach(function(fila){
                my_html += fila+",";
            });
            $('#ots').val(my_html)
        } else {
            $('#ots').val("")
        }
    }

    function limpiar_datos(){
        document.getElementById("detalle_list").innerHTML = "";
        document.getElementById("visor").innerHTML = "";
        cargar_datos(rendicion);
    }


    $(document).ready(function(){
        tabla_datos = $('.dataTabless').DataTable({
            pageLength: 20,
            //pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[0, "desc"]],
            ajax:  "{{ url('rendicion/datatable') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Rendiciones Teledata'},
                {extend: 'pdf', title: 'Rendiciones Teledata'},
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
            columnDefs: [
                { targets: 3, render: $.fn.dataTable.render.number('.', ',', 0, '') },
                { targets: 4, render: $.fn.dataTable.render.number('.', ',', 0, '') }
            ],
            columns: [
                { data: 'id', name: 'id', width: '5% !important'},
                { data: 'fecha_rendicion', name: 'fecha_rendicion', width: '7% !important'},
                { data: 'usuarios_id', name: 'usuarios_id', width: '13% !important'},
                { data: 'monto_recibido', name: 'monto_recibido', class:'text-right', width: '6% !important'},
                { data: 'monto_rendido', name: 'monto_rendido', class:'text-right', width: '7% !important' },
                { data: 'observaciones', name: 'observaciones', width: '18% !important'},
                { data: 'estado', name: 'estado', width: '8% !important'},
                { data: 'vobo1', name: 'vobo1', width: '12% !important'},
                { data: 'vobo2', name: 'vobo2', width: '12% !important'},
                { data: 'fecha_pago', name: 'fecha_pago', width: '7% !important'},
                { data: 'opciones', name: 'opciones', width: '5% !important'}
            ],
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        var l = $( '.ladda-button' ).ladda();

    });

    $('#modalFormulario').on('hidden.bs.modal', function () {
        tabla_datos.ajax.reload();
    });


    $(document).on('click', '.detalleRend', function() {
        $('#modal-detalle-rend').modal('show');
        // parametros para armar la data table
        let id = $(this).attr('attr');
        $(".nro_rend").html(id);

        $.ajax({
            type: 'GET',
            dataType:'json',
            url:`{{ url('/') }}/rendiciones/${id}`,

            success:function(datos){
                if (!datos.error) {
                    my_html = '<div class="card-group">';
                    datos.data.comprobantes.forEach(function(fila){
                        my_html += `<div class="card"><div class="col-md-1"> ${crear_html_archivo(fila.archivo)} </div></div>` ;
                    });
                    my_html += `</div>`;
                    $('#comprobantess').html(my_html);
                } else {
                    bootbox.alert('<p class="text-danger"><b> Error '+datos.error+'</b></p>' );
                }
            }
        });


        let url = "{{ url('rendicion/detalle') }}/"+id;
        try{
            tablita = $('#tabla_detalle_rend').DataTable({
            	"autoWidth": false,
            	"destroy": true,
            	"paging": true,
        		"searching": true,
    	        "processing": true,
    	        "serverSide": false,
    	        "order": [[2, 'asc']],
    	        "ajax": url,
                "columnDefs": [
                    { targets: 6, render: $.fn.dataTable.render.number('.', ',', 0, '') },
                ],
    	        "columns": [
                            { data: 'ots_rendicion', name: 'ots_rendicion', width: '10% !important' },
                            { data: 'tipo', name: 'tipo', width: '20% !important'},
                            { data: 'fecha', name: 'fecha', width: '10% !important'},
                            { data: 'comprobante', name: 'comprobante', width: '10% !important'},
                            { data: 'archivo', name: 'archivo', width: '10% !important'},
                            { data: 'descripcion', name: 'descripcion', width: '30% !important'},
                            { data: 'valor', name: 'valor', width: '10% !important'},
    	                 ],
    	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
    	    });
        } catch (e){
            console.error(e);

        }
    });


    $(document).on('click', '.ver-ots', function() {
        $('#modal-ots').modal('show');
        // parametros para armar la data table

        var url = "{{ url('ots_ver_mis_ot') }}";
        try{
            tablita = $('#tabla_ver_ots').DataTable({
                "autoWidth": false,
                "destroy": true,
                "paging": true,
                "searching": true,
                "processing": true,
                "serverSide": false,
                "order": [[0, 'desc']],
                "ajax": url,
                "columns": [
                            { data: 'ticket_id', name: 'id', width: '10% !important' },
                            { data: 'nombre_tipo', name: 'tipo', width: '15% !important'},
                            { data: 'cliente', name: 'cliente', width: '35% !important'},
                            { data: 'Conexion', name: 'servicio', width: '25% !important'},
                            { data: 'fecha_visita', name: 'fecha', width: '15% !important'},
                        ],
                "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
            });
        } catch (e){
            console.error(e);
        }
    });


    function puedo_grabar(){
        let usuario = document.getElementById('usuario').value
        let fecha = document.getElementById('fecha').value
        let recibido = document.getElementById('recibido').value
        //usuario = usuario.options[usuario.selectedIndex].value
        /*try{
            tipo_rendicion = tipo_rendicion.options[tipo_rendicion.selectedIndex].value
        } catch (error) {
            tipo_rendicion = ''
        }*/
        console.log(usuario,fecha,recibido)
        if ((usuario != '') && (usuario != null) && (fecha != '') && (fecha != null) && (recibido != '') && (recibido != null)) {
            return true
        }
        return false;
    }


    function grabar_formulario(){
        if (!puedo_grabar()) {
            bootbox.alert('<p class="text-danger"><b>Debe completar los datos para crear la Rendición</b></p>' );
            return false;
        }

        let url = `{{ url('/') }}/rendiciones`;
        let tipo = "POST";
        let accion = "Creada";
        if (rendicion_id > 0){
            url=`{{ url('/') }}/rendiciones/${rendicion_id}`;
            tipo = "PUT";
            accion = "Modificada";
        }

        rendicion = {
            _method:tipo,
            _token: "{{ csrf_token() }}",
            usuarios_id:$('#usuario option:selected').val(),
            fecha_rendicion:$('#fecha').val(),
            monto_recibido:$('#recibido').val(),
            observaciones:$('#observaciones').val(),
        }
        console.log("rendicion",rendicion);
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: rendicion,
            success: function(response) {
                if (response.error){
                    bootbox.alert('Ha ocurrido un error: '+ response.error );
                } else {
                    rendicion_id = response.data.id;
                    $('.title-nro').html(rendicion_id);
                    $('.evento').html("Modificar");
                    $('.btnAddDetalle').css('visibility', 'visible');
                    $('.pAddDetalle').css('visibility', 'hidden');
                    bootbox.alert("Rendición " + accion);
                }
                tabla_datos.ajax.reload();
            },
            error: function (jqXHR, exception) {
                errores = null;
                console.log(jqXHR);
                obj = jqXHR.responseJSON ? jqXHR.responseJSON.errors : jqXHR.statusText;
                Object.keys(obj).forEach(function(key) {
                    errores += obj[key];
                });
                bootbox.alert('Ha ocurrido un error '+ errores );
            }
        });
    }


    function modalFormulario(id) {
        
        limpiar_datos();
        rendicion_id = id;
        if (id == 0){
            $('.evento').html("Crear");
            $('.accion').html("Crear");
            $('.btnAddDetalle').css('visibility', 'hidden');
            $('.pAddDetalle').css('visibility', 'visible');
            $('#modalFormulario').modal({show:true, keyboard:false, backdrop:'static'});
            document.getElementById("detalle_list").innerHTML = "";
        } else {
            $('.btnAddDetalle').css('visibility', 'visible');
            $('.pAddDetalle').css('visibility', 'hidden');
            $.ajax({
                type: 'GET',
                dataType:'json',
                url:`{{ url('/') }}/rendiciones/${id}`,

                success:function(datos){
                    if (!datos.error) {
                        rendicion = {
                            id:datos.data.id,
                            usuario:datos.data.usuarios_id,
                            fecha:datos.data.fecha_rendicion,
                            recibido:datos.data.monto_recibido,
                            observaciones:datos.data.observaciones,
                            detalle:datos.data.detalle,
                            comprobantes:datos.data.comprobantes,
                            ots:datos.data.ots,
                        }
                        cargar_datos(rendicion);
                        $('.title-nro').html(datos.id);
                        $('#modalFormulario').modal({show:true, keyboard:false, backdrop:'static'});
                    } else {
                        bootbox.alert('<p class="text-danger"><b> Error '+datos.error+'</b></p>' );
                    }
                }
            });
            $('.evento').html("Modificar");
            $('.accion').html("Editar");
        }
    }


    function agregar_fila(data=detalle){
        filas += 1;
        let tr = document.createElement("tr");
        tr.id = `row_${filas}`;
        let tds = document.createElement("td");
        data.ots_rendicion = data.ots_rendicion ? data.ots_rendicion : document.getElementById('ots').value;
        
        let td = `<select name="tipo[${filas}]" id="tipo_${filas}" class="form-control detalles"
                    onchange="graba_detalle(${filas})" ><option value="">-Seleccione-</option>`;
                tipos.forEach((item) => {
                    if (item.id == data.rendicion_tipos_id) {
                        td += `<option value="${item.id}" selected>${item.tipo}</option>`;
                    } else {
                        td += `<option value="${item.id}">${item.tipo}</option>`;
                    }
                });
            td += `</select>`;
        tds.innerHTML = td;
        tr.appendChild(tds);
                // TODO:   only colocar las ots de la fila
        td = `<input name="ots_rendicion[${filas}]" id="ots_rendicion_${filas}" type="text" value="${data.ots_rendicion}"
            onchange="graba_detalle(${filas})" placeholder="OTs relacionada" class="form-control input-sm">`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);
    
        td = `<select name="proyecto[${filas}]" id="proyecto_${filas}" class="form-control"
                    onchange="graba_detalle(${filas})" ><option value="">-Seleccione-</option>`;
                proyectos.forEach((item) => {
                    if (item.id == data.proyectos_id) {
                        td += `<option value="${item.id}" selected>${item.nombre}</option>`;
                    } else {
                        td += `<option value="${item.id}">${item.nombre}</option>`;
                    }
                });
        td += `</select>`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<select name="tipo_comprob[${filas}]" id="tipo_comprob_${filas}" class="form-control"
                    onchange="graba_detalle(${filas})" >`;
                tipo_comprobantes.forEach((item) => {
                    if (item == data.tipo_comprob) {
                        td += `<option value="${item}" selected>${item}</option>`;
                    } else {
                        td += `<option value="${item}">${item}</option>`;
                    }
                });
        td += `</select>`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);


        td = `<input name="comprobante[${filas}]" id="comprobante_${filas}" type="text" value="${data.comprobante}"
            onchange="graba_detalle(${filas})" placeholder="Nro Comprobante" class="form-control input-sm">
            <input type="hidden" id="detalle_${filas}" value="${data.id}">`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<input name="fecha[${filas}]" id="fecha_${filas}" type="date" value="${data.fecha}"
            onchange="graba_detalle(${filas})" placeholder="Fecha Comprobante" class="form-control input-sm">`;
        tds = document.createElement("td");        
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<input name="descripcion[${filas}]" id="descripcion_${filas}" type="text" value="${data.descripcion ? data.descripcion : '' }"
            onchange="graba_detalle(${filas})" placeholder="Descripcion" class="form-control input-sm">`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<input name="valor[${filas}]" id="valor_${filas}" type="text" value="${data.valor}"
            onchange="graba_detalle(${filas})" placeholder="Valor" class="form-control input-sm">`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<span class="td-img-${filas}"></span>`;
        if (data.archivo) {
            // td = crear_html_archivo(data.archivo);
            td = `<span class="td-img-${filas}">${crear_html_archivo(data.archivo)}</span>`
        }
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<input name="archivo[${filas}]" id="archivo_${filas}" type="file" value="${data.archivo}" multiple
            onchange="carga_foto(this)" data_id=${filas} class="form-control filita_${filas} input-sm">`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<button class="btn btn-primary pull-right" type="button" 
        onclick="eliminar_fila(${filas})"><i class="fa fa-trash"></i> </button>`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);
        document.getElementById("detalle_list").appendChild(tr);

    }

    function crear_html_archivo(archivo){
        return `<a target="_blank" class="lightbox" href="{{url('/')}}/storage/archivos/${archivo}">
                    <img src="{{url('/')}}/storage/archivos/${archivo}" alt="" style="max-width:30px; max-height:30px; min-width:30px; min-height:20px; border:3px solid blue;">
                </a>`;
    }

    function graba_detalle(fila){
        let tipo_r = $('#tipo_'+fila+' option:selected').val();
        let ots_rendicion = $('#ots_rendicion_'+fila).val();
        let proyecto = $('#proyecto_'+fila).val();
        let tipo_comprob = $('#tipo_comprob_'+fila).val();
        let comprobante = $('#comprobante_'+fila).val();
        let fecha = $('#fecha_'+fila).val();
        let descripcion = $('#descripcion_'+fila).val();
        let valor = $('#valor_'+fila).val();
        let archivo = $('#archivo_'+fila).val();
        let detalle = $('#detalle_'+fila).val();

        if(((tipo_r != "") && (fecha != "") && (comprobante != "")) && (Number(valor) != NaN) && (Number(valor) != 0) && (Number(rendicion_id) > 0)){
            let url = "{{url('/rendicion/store_detalle')}}";
            let tipo = "POST";
            if ((detalle != null) && (detalle != '') && (Number(detalle) > 0)) {
                url=`{{ url('/') }}/rendicion/update_detalle/${Number(detalle)}`;
                tipo = "PUT";
            } 
            let form = {
                    _token: "{{ csrf_token() }}",
                    _method: tipo,
                    rendiciones_id: rendicion_id,
                    tipo: tipo_r,
                    ots_rendicion: ots_rendicion,
                    proyectos_id: proyecto,
                    tipo_comprob: tipo_comprob,
                    comprobante: comprobante,
                    fecha: fecha,
                    descripcion: descripcion,
                    valor: valor,
                    archivo: archivo,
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
                title: "¿Seguro(a) que desea eliminar fila de detalle de la rendición?", 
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
                        url: "{{url('rendicion/detalle')}}/"+id,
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

    $(document).on('click', '.generaPdf', function(e){
        var link = this.href;
        
        e.preventDefault();
        swal({ 
                title: "¿Confirma Generación de rendición en Pdf?", 
                text: "Este proceso demora algunos segundos...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    window.open(link, '_blank');
                    setTimeout('location.reload()', 3000);
                }
            }
        );
    });

    function carga_foto(e){

        let fileArray = e.files;
        let form = $('#form-fotos')[0];
        let formData = new FormData(form);
        let largo = fileArray.length;
        let pos = ""+e.attributes.data_id.nodeValue;
        pos = pos.replace('"', '');

        let detalle = $('#detalle_'+pos).val();
        let html='<span class="text-muted loading circle fa-2x">'+largo+'</span>';
        $('#visor').html(html);

        // formData.enctype
        for (var i = 0; i < largo; i++) {
            formData.append('arr_fotos[]', e.files[i]);
            formData.append('detalle_id', detalle);
            formData.append('rendicion_id', rendicion_id);

            $.ajax({

                type: "POST",
                method: "POST",
                url: "{{url('/')}}/rendicion/subir_foto",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                dataType: "JSON",
                data: formData,
                tryCount: 0,
                retryLimit: 10,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    $('#visor').html(data.mensaje);
                    $('.filita_'+pos).addClass('bordered-blue');
                    let htmlf = crear_html_archivo(data.path)
                    $('.td-img-'+pos).html(htmlf);
                },
                error: function(xhr, textStatus, errorThrown ) {
                    if (textStatus == 'timeout') {
                        this.tryCount++;

                        if (this.tryCount <= this.retryLimit) {
                            //try again
                            $('#visor').html('Error al cargar archivo... intento ' +  tryCount + ' de: ' + retryLimit);
                            $.ajax(this);
                            return;
                        } else {
                            $('#visor').html('Error al cargar archivo... se agotaron los intentos ');
                        }
                        return;
                    }
                    if (xhr.status == 500) {
                        $('#visor').html('Error al cargar archivo... error de servidor');
                    } else if (xhr.status == 400) {
                        if ( (xhr.responseJSON != null) && (xhr.responseJSON.mensaje != null) ){
                            $('#visor').html('Error al cargar archivo...' + xhr.responseJSON.mensaje);
                        } else {
                            $('#visor').html('Error al cargar archivo...' + textStatus);
                        }
                    } else {
                        if ( xhr.responseJSON.mensaje != null ){
                            $('#visor').html('Error al cargar archivo...' + xhr.responseJSON.mensaje);
                        } else {
                            $('#visor').html('Error al cargar archivo... error desconocido');
                        }                    
                    }
                }
            });
        }
    }


    function carga_img_rendicion(e){

        let fileArray = e.files;
        let form = $('#form-images')[0];
        let formData = new FormData(form);
        let largo = fileArray.length;

        let html='<span class="text-muted loading circle fa-2x">'+largo+'</span>';
        $('#visor').html(html);

        // formData.enctype
        for (var i = 0; i < largo; i++) {
            formData.append('arr_fotos[]', e.files[i]);
            formData.append('rendicion_id', rendicion_id);

            $.ajax({

                type: "POST",
                method: "POST",
                url: "{{url('/')}}/rendicion/subir_img_rendicion",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                dataType: "JSON",
                data: formData,
                tryCount: 0,
                retryLimit: 10,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    $('#visor').html(data.mensaje);
                    $('#img_rendicion').addClass('bordered-blue');
                    $('#cantidad_imagenes').val(data.cantidad);
                },
                error: function(xhr, textStatus, errorThrown ) {
                    if (textStatus == 'timeout') {
                        this.tryCount++;

                        if (this.tryCount <= this.retryLimit) {
                            //try again
                            $('#visor').html('Error al cargar archivo... intento ' +  tryCount + ' de: ' + retryLimit);
                            $.ajax(this);
                            return;
                        } else {
                            $('#visor').html('Error al cargar archivo... se agotaron los intentos ');
                        }
                        return;
                    }
                    if (xhr.status == 500) {
                        $('#visor').html('Error al cargar archivo... error de servidor');
                    } else if (xhr.status == 400) {
                        if ( (xhr.responseJSON != null) && (xhr.responseJSON.mensaje != null) ){
                            $('#visor').html('Error al cargar archivo...' + xhr.responseJSON.mensaje);
                        } else {
                            $('#visor').html('Error al cargar archivo...' + textStatus);
                        }
                    } else {
                        if ( xhr.responseJSON.mensaje != null ){
                            $('#visor').html('Error al cargar archivo...' + xhr.responseJSON.mensaje);
                        } else {
                            $('#visor').html('Error al cargar archivo... error desconocido');
                        }                    
                    }
                }
            });
        }
    }

    $(document).on('click', '.rechazoVobo1', function(e){
        var link = this.href;
        e.preventDefault();
        let id = $(this).attr('rend');

        swal({ 
                title: `¿Confirma rechazo de Rendición ${id} ?`, 
                text: " Usuario que envió rendición podrá volver a modificarla para reenviarla...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax({
                        type: 'GET',
                        dataType:'json',
                        url: "{{url('rendicion/rechazo_vobo1')}}/"+id,
                        success:function(datos){
                            bootbox.alert('Rendición Rechazada' );
                            tabla_datos.ajax.reload();
                        }
                    });
                }
            }
        );
    });


    $(document).on('click', '.darVobo1', function(e){
        var link = this.href;
        e.preventDefault();
        let id = $(this).attr('rend');

        swal({ 
                title: `¿Confirma 1ra Aprobación de Rendición ${id} ?`, 
                text: "Aprobación de Rendición...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax({
                        type: 'GET',
                        dataType:'json',
                        url: "{{url('rendicion/vobo1')}}/"+id,
                        success:function(datos){
                            bootbox.alert('Rendición Aprobada' );
                            tabla_datos.ajax.reload();
                        }
                    });
                }
            }
        );
    });


    $(document).on('click', '.darVobo2', function(e){
        var link = this.href;
        e.preventDefault();
        let id = $(this).attr('rend');

        swal({ 
                title: `¿Confirma Aprobación de Finanzas a Rendición ${id} ?`, 
                text: "Aprobación de Finanzas...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax({
                        type: 'GET',
                        dataType:'json',
                        url: "{{url('rendicion/vobo2')}}/"+id,
                        success:function(datos){
                            if (datos.error) {
                                bootbox.alert('Error: ' + datos.error );
                            } else {
                                bootbox.alert('Rendición Aprobada' );
                            }
                            tabla_datos.ajax.reload();

                        }
                    });
                }
            }
        );
    });

    $(document).on('click', '.enviaRend', function(e){
        var link = this.href;
        e.preventDefault();
        let id = $(this).attr('rend');

        swal({ 
                title: `¿Confirma Envío de Rendición ${id} ?`, 
                text: "Rendición se enviará para primera aprobación...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax({
                        type: 'GET',
                        dataType:'json',
                        url: "{{url('rendicion/enviar')}}/"+id,
                        success:function(datos){
                            if (datos.error) {
                                bootbox.alert('Error: ' + datos.error );
                            } else {
                                bootbox.alert('Rendición Enviada' );
                            }
                            tabla_datos.ajax.reload();
                        }
                    });
                }
            }
        );
    });


    $(document).on('click', '.fechaPago', function(e){
        var link = this.href;
        e.preventDefault();
        let id = $(this).attr('rend');

        swal({ 
                title: `¿Confirma Fecha de pago a rendición ${id} ?`, 
                text: "Se agregará fecha de pago de hoy a rendición...", 
                type: "warning", 
                showCancelButton: true,
                cancelButtonText: "Cancelar", 
                cancelButtonColor: "#339933",
                confirmButtonColor: "#5cb85c",
                confirmButtonText: "¿Confirmar!", 
                closeOnConfirm: true
            },
            function(isConfirm){
                if(isConfirm){
                    $.ajax({
                        type: 'GET',
                        dataType:'json',
                        url: "{{url('rendicion/fecha_pago')}}/"+id,
                        success:function(datos){
                            if (datos.error) {
                                bootbox.alert('Error: ' + datos.error );
                            } else {
                                bootbox.alert('Fecha OK' );
                            }
                            tabla_datos.ajax.reload();
                        }
                    });
                }
            }
        );
    });

</script>
@stop