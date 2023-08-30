@extends('layouts.app')
@section('title', 'Guías de Despacho')
@section('content')
<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;}
                        .dataTabless>thead>tr>th{background-color: #2775c8!important;color:white!important;}
                        .tablita{border-collapse:separate;border-spacing: 10px 5px;}</style>
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Listado de Guías de Despacho</h2>
		</div>
		<div class="col-lg-3">
            <div class="head-list" style="padding: 10px;">
                <button class="btn btn-success pull-right" onclick="modalFormulario(0)" ><i class="fa fa-plus"></i> <b>Nueva Guía de Despacho</b> </button>
            </div>
		</div>
	</div>

	<hr class="hr-sin-top">

	@include('layouts.message')
    @include('guias.modal_detalle_gd')
    @include('guias.modal_cliente')

    <!-- formulario -->
    <div class="container-fluid">
        <div id="modalFormulario" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="myModalLabel"><span class="accion"></span> Guía de Despacho ***<span class="title-nro"></span> </h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label"> Cliente: </label>
                                    <select class="selectpicker form-control" name="rut" id="rut" data-live-search="true" onchange="cargaDireccion()">
                                        <option value="">-Digite y Seleccione-</option>
                                        @foreach($clientes as $cliente)
                                            <option value="{{$cliente->id}}" rut="{{$cliente->rut}}" direccion="{{$cliente->direccion}}">{{$cliente->rut}}-{{$cliente->dv}} | {{$cliente->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label> Fecha Guía </label>
                                    <input type="date" name="fecha" id="fecha" class="form-control" value="{{$fecha}}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label> Tipo Guía BSale </label>
                                    <select  name="tipo_guia" id="tipo_guia" class="form-control" >
                                        @foreach($tipo_guias as $key => $value)
                                            <option value="{{$key}}">{{$key}}- {{$value}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="form-group">
                                    <label class="control-label" for="direccion_destino"> Dirección de Destino </label>
                                    <input id="direccion_destino" name="direccion_destino" type="text" placeholder="Dirección de Destino" class="form-control input-sm">
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="control-label" for="comuna_destino"> Comuna Destino </label>
                                    <input id="comuna_destino" name="comuna_destino" type="text" placeholder="Comuna Destino" class="form-control input-sm">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label" for="destinatario"> Destinatario </label>
                                    <input id="destinatario" name="destinatario" type="text" placeholder="Destinatario" class="form-control input-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <p class="control-label" for="button">&nbsp;</p>
                                    <button class="btn btn-primary pull-right" type="button" onclick="grabar_formulario()"><i class="fa fa-save" onclick="grabar_formulario()"></i> <span class="evento" onclick="grabar_formulario()">Grabar</span> Encabezado </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p class="control-label pAddDetalle" for="button">Debe Grabar el encabezado para mostrar la opción de agregar detalle a la Guía de Despacho...</p>
                                </div>
                            </div>
                            <div class="col-md-3">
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
                                        <th  width="10%">Cantidad</th>
                                        <th  width="35%">Equipo</th>
                                        <th  width="35%">Observaciones</th>
                                        <th  width="10%">Valor</th>
                                        <th  width="10%">Opcionesss</th>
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
                    <th class="table-success" width="3%"> ID  </th>
                    <th class="table-success" width="7%"> Fecha  </th>
                    <th class="table-success" width="20%"> Cliente </th>
                    <th class="table-success" width="28%"> Direccion Destino </th>
                    <th class="table-success" width="7%"> Ticket/OT </th>
                    <th class="table-success" width="7%"> N° Guía </th>
                    <th class="table-success" width="10%"> Tipo Guía </th>
                    <th class="table-success" width="5%"> Detalles </th>
                    <th class="table-success" width="13%"> Opciones </th>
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
    let tabla;
    let filas = 0;
    let guia_id = 0;
    let equipos = {!! json_encode($equipos) !!};
    let tabla_datos = null;
    let guias = {
        id:0,
        rut:'',
        fecha:'',
        tipo_guia:5,
        direccion_destino:'',
        comuna_destino:'',
        destinatario:''
    }

    let detalle = {
        id:'',
        cantidad:1,
        equipo:'',
        observaciones:'',
        valor:0
    }

    function cargar_datos(data){
        $('#fecha').val(data.fecha);
        $('#rut').val(data.rut);
        $('#rut').trigger('change');

        $('#tipo_guia').val(data.tipo_guia);
        $('#tipo_guia').trigger('change');

        $('#direccion_destino').val(data.direccion_destino);
        $('#comuna_destino').val(data.comuna_destino);
        $('#destinatario').val(data.destinatario);
        console.log(data);
        if (data.detalle != null) {
            data.detalle.forEach(function(fila){
                //console.log("filas", fila)
                agregar_fila(fila);
            });
        } else {
            console.log("no detalle data")
        }
    }

    function cargaDireccion(){
        let datito = $('#rut option:selected').attr('direccion');
        if ($('#direccion_destino').val() == "") {
            $('#direccion_destino').val(datito) 
        }
        console.log( "direccion_destino",$('#direccion_destino').val() , "datito", datito)
    }

    function limpiar_datos(){
        $('#detalle_list').html('');
        cargar_datos(guias);
    }


    $(document).ready(function(){
        tabla_datos = $('.dataTabless').DataTable({
            pageLength: 20,
            //pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[0, "desc"]],
            ajax:  "{{ url('guia/dataGuias') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Guías de Despacho Teledata'},
                {extend: 'pdf', title: 'Guías de Despacho Teledata'},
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
                        { data: 'id', name: 'id', width: '5% !important'},
                        { data: 'fecha', name: 'fecha', width: '7% !important'},
                        { data: 'nombre', name: 'nombre', width: '20% !important'},
                        { data: 'direccion_destino', name: 'direccion_destino', width: '28% !important'},
                        { data: 'ticket_id', name: 'ticket_id', width: '7% !important' },
                        { data: 'nro_guia', name: 'nro_guia', width: '7% !important'},
                        { data: 'tipo_guia', name: 'tipo_guia', width: '10% !important'},
                        { data: 'detalles', name: 'detalles', width: '6% !important'},
                        { data: 'opciones', name: 'opciones', width: '10% !important'}
                    ],
           
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        var l = $( '.ladda-button' ).ladda();

    });

    $('#modalFormulario').on('hidden.bs.modal', function () {
        tabla_datos.ajax.reload();
    });


    $(document).on('click', '.detalleGD', function() {
        $('#modal-detalle-gd').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        var nro_gd = $(this).attr('nro_gd');
        $(".nro_gd").html(nro_gd);

        var url = "{{ url('guia/detalle') }}/"+id;
        try{
            tablita = $('#tabla_detalle_gd').DataTable({
            	"autoWidth": false,
            	"destroy": true,
            	"paging": true,
        		"searching": true,
    	        "processing": true,
    	        "serverSide": false,
    	        "order": [[1, 'asc']],
    	        "ajax": url,
    	        "columns": [
    	                    { data: 'cantidad', name: 'cantidad', width: '10% !important' },
    	                    { data: 'productos_id', name: 'productos_id', width: '40% !important'},
                            { data: 'observaciones', name: 'observaciones', width: '40% !important'},
                            { data: 'valor', name: 'valor', width: '10% !important'},
    	                 ],
    	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
    	    });
        } catch (e){
            console.error(e);

        }
    });

    $(document).on('click', '.verCliente', function() {
        $('#modal-cliente').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');

        var url = "{{ url('guia/get_client_data') }}/"+id+"/1";
        console.log(url);
        try{
            $('#tabla_cliente').DataTable({
            	"autoWidth": false,
            	"destroy": true,
            	"paging": true,
        		"searching": true,
    	        "processing": true,
    	        "serverSide": false,
    	        "order": [[1, 'asc']],
    	        "ajax": url,
    	        "columns": [
    	                    { data: 'rut', name: 'rut'},
    	                    { data: 'nombre', name: 'nombre'},
                            { data: 'giro', name: 'giro'},
                            { data: 'direccion', name: 'direccion'},
                            { data: 'ciudad', name: 'ciudad'},
                            { data: 'correo', name: 'correo'},
    	                 ],
    	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
    	    });
        } catch (e){
            console.error(e);
        }
    });


    function puedo_grabar(){
        let rut = document.getElementById('rut').value
        let fecha = document.getElementById('fecha').value
        let tipo_guia = document.getElementById('tipo_guia')
        try{
            tipo_guia = tipo_guia.options[tipo_guia.selectedIndex].value
        } catch (error) {
            tipo_guia = ''
        }
        console.log(rut,fecha,tipo_guia)
        if ((rut != '') && (rut != null) && (fecha != '') && (fecha != null) && (tipo_guia != '') && (tipo_guia != null)) {
            return true
        }
        return false;
    }


    function grabar_formulario(){
        if (!puedo_grabar()) {
            bootbox.alert('<p class="text-danger"><b>Debe completar los datos para crear la Guía</b></p>' );
            return false;
        }

        let url = `{{ url('/') }}/guias`;
        let tipo = "POST";
        let accion = "Creado";
        if (guia_id > 0){
            url=`{{ url('/') }}/guias/${guia_id}`;
            tipo = "PUT";
            accion = "Modificado";
        }

        guia = {
            _method:tipo,
            _token: "{{ csrf_token() }}",
            rut:$('#rut option:selected').val(),
            fecha:$('#fecha').val(),
            tipo_guia:$('#tipo_guia option:selected').val(),
            direccion_destino:$('#direccion_destino').val(),
            comuna_destino:$('#comuna_destino').val(),
            destinatario:$('#destinatario').val(),
        }
        console.log("guia",guia);
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: guia,
            success: function(response) {
                console.log("response",response.data);
                guia_id = response.data.id;
                $('.title-nro').html(guia_id);
                $('.evento').html("Modificar");
                $('.btnAddDetalle').css('visibility', 'visible');
                $('.pAddDetalle').css('visibility', 'hidden');
                bootbox.alert("Guía Despacho " + accion);
                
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
        guia_id = id;
        if (id == 0){
            $('.evento').html("Crear");
            $('.accion').html("Crear");
            $('.btnAddDetalle').css('visibility', 'hidden');
            $('.pAddDetalle').css('visibility', 'visible');
        } else {
            $('.btnAddDetalle').css('visibility', 'visible');
            $('.pAddDetalle').css('visibility', 'hidden');
            $.ajax({
                type: 'GET',
                dataType:'json',
                url:`{{ url('/') }}/guias/${id}`,

                success:function(datos){
                    guia = {
                        id:datos.data.id,
                        rut:datos.data.rut,
                        fecha:datos.data.fecha,
                        tipo_guia:datos.data.tipo_guia,
                        direccion_destino:datos.data.direccion_destino,
                        comuna_destino:datos.data.comuna_destino,
                        destinatario:datos.data.destinatario,
                        detalle:datos.data.detalle,
                    }
                    cargar_datos(guia);
                    $('.title-nro').html(datos.id);
                }
            });
            $('.evento').html("Modificar");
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
        let td = `<input name="cantidad[${filas}]" id="cantidad_${filas}" type="text" value="${data.cantidad}"
            onchange="graba_detalle(${filas})" placeholder="Cantidad" class="form-control input-sm">
            <input type="hidden" id="detalle_${filas}" value="${data.id}">  `;
        
        tds.innerHTML = td;
        tr.appendChild(tds);  
        
        td = `<select name="equipo[${filas}]" id="equipo_${filas}" class="form-control detalles"
                    onchange="graba_detalle(${filas})" ><option value="">-Seleccione-</option>`;
                equipos.forEach((item) => {
                    if (item.id == data.productos_id) {
                        td += `<option value="${item.id}" selected>${item.nombre}</option>`;
                    } else {
                        td += `<option value="${item.id}">${item.nombre}</option>`;
                    }
                });
            td += `</select>`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);
                 
        td = `<input name="observaciones[${filas}]" id="observaciones_${filas}" type="text" value="${data.observaciones ? data.observaciones : '' }"
            onchange="graba_detalle(${filas})" placeholder="Observaciones" class="form-control input-sm">`;
        tds = document.createElement("td");
        tds.innerHTML = td;
        tr.appendChild(tds);

        td = `<input name="valor[${filas}]" id="valor_${filas}" type="text" value="${data.valor}"
            onchange="graba_detalle(${filas})" placeholder="Valor" class="form-control input-sm">`;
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


    function graba_detalle(fila){
        let cantidad = $('#cantidad_'+fila).val();
        let equipo = $('#equipo_'+fila).val();
        let observaciones = $('#observaciones_'+fila).val();
        let valor = $('#valor_'+fila).val();
        let detalle = $('#detalle_'+fila).val();
        console.log("detalle", detalle);
        if(((equipo != "") || (observaciones != "")) && (Number(cantidad) != NaN) && (Number(cantidad) != 0)){
            let url = "{{url('/guia/store_detalle')}}";
            let tipo = "POST";
            if ((detalle != null) && (detalle != '') && (Number(detalle) > 0)) {
                url=`{{ url('/') }}/guia/update_detalle/${Number(detalle)}`;
                tipo = "PUT";
            } 
            let form = {
                    _token: "{{ csrf_token() }}",
                    _method: tipo,
                    guias_despacho_id: guia_id,
                    equipo: equipo,
                    cantidad: cantidad,
                    observaciones: observaciones,
                    valor: valor,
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
                title: "¿Seguro(a) que desea eliminar fila de detalle de la guía?", 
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
                        url: "{{url('guia/detalle')}}/"+id,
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
            let id = $(this).attr('gd');

            $.ajax({
                type: 'GET',
                dataType:'json',
                url: "{{url('guia/validar_guia')}}/"+id,

                success:function(datos){
                    console.log(datos)
                    if (datos.data == "NO") {
                        bootbox.alert('Ha ocurrido un error ...  no se puede crear guia sin detalle o con cantidades o valores menores a 1' );
                        return;
                    } else if (datos.data != "SI") {
                        bootbox.alert('Ha ocurrido un error desconocido' );
                        return;
                    } else {
                        swal({ 
                                title: "¿Confirma Generación de Guía de Despacho?", 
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
                    }
                }
            });
	    });

</script>
@stop