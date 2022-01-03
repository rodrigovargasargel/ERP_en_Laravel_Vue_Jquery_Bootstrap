@extends('layouts.app')
@section('title', 'Listado de OTs')
@section('content')
<link href="{{ asset('css/plugins/carousel/owl.carousel.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/owl.theme.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/magnific-popup.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/plugins/carousel/animate.css') }}" rel="stylesheet">
<!-- <link href="{{ asset('css/plugins/carousel/style.css') }}" rel="stylesheet">  -->
<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;} .valor_cobro{font-size:0.9em;text-align:right;}</style>
<!-- 23c6c8 -->
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Listado de Órdenes de Trabajo</h2>
		</div>
		<div class="col-lg-3">

		</div>
	</div>

	<hr class="hr-sin-top">

	@include('layouts.message')
	@include('ticket_ot.modal_trabajos')
	@include('ticket_ot.modal_equipos')
	@include('ticket_ot.modal_comentarios')
    @include('ticket_ot.modal_cierre_ot')
    @include('ticket_ot.modal_subir_fotos')

    @if ((@Auth::user()->tipo_usuario ==1) || (@Auth::user()->tipo_usuario ==0))
        @include('ticket_ot.modal_cerrar_ot')
    @endif

    @include('ticket_ot.entregas.form_equipos')

    <div  class="table-responsive">
        @if (@Auth::user()->nivel !=1)
            <table class="table table-bordered dataTabless">
                <thead>
                    <tr>
                        <th class="table-success"> N° OT </th>
                        <th class="table-success"> Tipo  </th>
                        <th class="table-success"> Cliente </th>
                        <th class="table-success"> Servicio </th>
                        <th class="table-success"> Fecha Visita </th>
                        <th class="table-success"> Fecha Crea/Edita </th>
                        <th class="table-success"> Técnico </th>
                        <th class="table-success"> Trabajos </th>
                        <th class="table-success"> Equipos </th>
                        <th class="table-success"> Cobrable</th>
                        <th class="table-success"> Estado </th>
                        <th class="table-success"> Opciones </th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        @else
            <table class="table table-bordered dataTabless">
                <thead>
                <tr>
                    <th class="table-success"> N° OT </th>
                    <th class="table-success"> Opciones </th>
                    <th class="table-success"> Cliente </th>
                    <th class="table-success"> Tipo  </th>
                    <th class="table-success"> Fecha Visita </th>
                    <th class="table-success"> Técnico</th>
                    <th class="table-success"> Cobrable</th>
                    <th class="table-success"> Estado </th>
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        @endif
    </div>
	<p class="text-center text-primary"><small> -- . -- </small></p>

</div>
<!-- historial -->
<div class="modal fade" id="myModal_historial" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Historial Ticket <div id="encabezado_ticket"></div></h4>
            </div>
            <div class="modal-body">
                <h3 style="width: 100%;background-color:#4CAF50;color:#fff;padding:0.1em;">Comentarios</h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="tabla_comentarios"></div>
                    </div>
                </div>
                <h3 style="width: 100%;background-color:#03A9F4;color:#fff;padding:0.1em;">Eventos</h3>
                <div class="row">
                    <div class="col-md-12">
                        <div id="tabla_auditoria"></div>
                    </div>
                </div>
            </div>
            {{-- <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary">Save changes</button>
            </div> --}}
        </div>
    </div>
</div>
@endsection

@section('mijava')
<script src="{{ asset('js/plugins/carousel/owl.carousel.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/jquery.easing.1.3.js') }}"></script>
<script src="{{ asset('js/plugins/carousel/custom.js') }}"></script>

<script type="text/javascript">

//ver servicios del modulo /clientes/listaCliente.blade.php
    $(document).on('click', '.detalle', function() {
        $('#modal-trabajos').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        var tkt = $(this).attr('tkt');
        $(".nro_ot").html(tkt);

        var url = "{{ url('ots/trabajos') }}/"+id;
        try{
            tablita = $('#tabla_ver_trabajos').DataTable({
                "autoWidth": false,
                "destroy": true,
                "paging": true,
                "searching": true,
                "processing": true,
                "serverSide": false,
                "order": [[1, 'asc']],
                "ajax": url,
                "columns": [
                            { data: 'nombre', name: 'nombre', width: '80% !important' },
                            { data: 'estado', name: 'estado', width: '20% !important'},
                         ],
                "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
            });
        } catch (e){
            console.error(e);
        }
            
    });


    $(document).ready(function(){
        $('.dataTabless').DataTable({
            pageLength: 20,
            //pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[4, "desc"]],
            ajax:  "{{ url('ots_datatable') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Ordenes de Trabajo Teledata'},
                {extend: 'pdf', title: 'Ordenes de Trabajo Teledata'},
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
            @if (@Auth::user()->nivel != 1)
                columns: [
                            { data: 'ticket_id', name: 'ticket_id', width: '10% !important'},
                            { data: 'nombre_tipo', name: 'nombre_tipo', width: '10% !important'},
                            { data: 'cliente', name: 'cliente', width: '10% !important'},
                            { data: 'Conexion', name: 'Conexion', width: '10% !important'},
                            { data: 'fecha_visita', name: 'fecha_visita', width: '10% !important'},
                            { data: 'updated_at', name: 'updated_at', width: '10% !important'},
                            { data: 'tecnico', name: 'tecnico', width: '10% !important'},
                            { data: 'detalles', name: 'detalles', width: '10% !important'},
                            { data: 'equipos', name: 'equipos', width: '10% !important'},
                            { data: 'cobrable', name: 'cobrable', width: '10% !important'},
                            { data: 'estado', name: 'estado', width: '10% !important'},
                            { data: 'opciones', name: 'opciones', width: '10% !important'}
                         ],
            @else
                columns: [
                            { data: 'ticket_id', name: 'ticket_id', width: '10% !important' },
                            { data: 'opciones', name: 'opciones', width: '10% !important'},
                            { data: 'cliente', name: 'cliente', width: '10% !important'},
                            { data: 'nombre_tipo', name: 'nombre_tipo', width: '10% !important'},
                            { data: 'fecha_visita', name: 'fecha_visita', width: '10% !important'},
                            { data: 'tecnico', name: 'tecnico', width: '10% !important'},
                            { data: 'cobrable', name: 'cobrable', width: '10% !important'},
                            { data: 'estado', name: 'estado', width: '10% !important'},
                         ],
            @endif
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        var l = $( '.ladda-button' ).ladda();

        $('.modal:has(.carousel)').on('shown', function() {
          var $carousel = $(this).find('.carousel');

          if ($carousel.data('carousel') && $carousel.data('carousel').sliding) {
            $carousel.find('.active').trigger($.support.transition.end);
          }
        });

    });


    $(document).on('click', '.equipos', function() {
        $('#modal-equipos').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        var tkt = $(this).attr('tkt');
        $(".nro_ot").html(tkt);

        var url = "{{ url('ots/equipos') }}/"+id;
        try{
            tablita = $('#tabla_ver_equipos').DataTable({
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
    	                    { data: 'equipo_id', name: 'equipo_id', width: '75% !important'},
                            { data: 'entregado', name: 'entregado', width: '15% !important'},
    	                 ],
    	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
    	    });
        } catch (e){
            console.error(e);

        }
    });

    $(document).on('click', '.fa-comments', function() {
        $('#modal-comentarios').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".crea").html($(this).attr('crea'));
        $(".area").html($(this).attr('area'));
        $(".cli").html($(this).attr('cli'));
        $(".est").html($(this).attr('est'));
        $(".fecha").html($(this).attr('fecha'));
        $(".tech").html($(this).attr('tech'));

        var url = "{{ url('ots/comentarios') }}/"+id;
        tablita = $('#tabla_ver_comentarios').DataTable({
        	"autoWidth": false,
        	"destroy": true,
        	"paging": true,
    		"searching": true,
	        "processing": true,
	        "serverSide": false,
	        "order": [[0, 'asc']],
	        "ajax": url,
	        "columns": [
	                    { data: 'fecha', name: 'fecha', width: '15% !important' },
	                    { data: 'usuarios_id', name: 'usuarios_id', width: '20% !important'},
	                    { data: 'comentario', name: 'comentario', width: '65% !important'},
	                 ],
	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
	    });
    });

    $(document).on('click', '.fa-cog', function() {
        var tkt = $(this).attr('attr');
    	$(".id_tkt").html(tkt);
        $("#nro_ot").val($(this).attr('ot'));
        $("#id_tkt").val(tkt);
        $('#modal-cierre-ot').modal('show');
        if ($(this).attr('estado') == 7 ) {
            $('.btn-cerrar').removeClass('hidden');
        } else {
            $('.btn-cerrar').addClass('hidden');
        }
        $("#fecha_llegada").val("");
        $("#hora_llegada").val("");
        $("#fecha_salida").val("");
        $("#hora_salida").val("");
        $("#fase").val("");
        $("#neutro").val("");
        $("#tierra").val("");
        $("#observaciones").val("");
        $.ajax({
            url: "{{ url('ots/datos_cierre') }}/"+tkt,
            type: "GET",
            dataType: "JSON",
            processData: false,
            contentType: false,

            success: function (data) {
                if (data.success == true){
                    $("#fecha_llegada").val(data.datos.fecha_llegada);
                    $("#hora_llegada").val((data.datos.hora_llegada).slice(0,5));
                    $("#fecha_salida").val(data.datos.fecha_salida);
                    $("#hora_salida").val((data.datos.hora_salida).slice(0,5));
                    $("#fase").val(data.datos.fase);
                    $("#neutro").val(data.datos.neutro);
                    $("#tierra").val(data.datos.tierra);
                    $("#observaciones").val(data.datos.observaciones);
                }
            }
        });
    });

    $(document).on('click', '.upload-foto', function() {
        let tkt = $(this).attr('attr');
        let imgs = $(this).attr('imgs');
        console.log(tkt);
        console.log(imgs);
    	$(".id_tkt").html(tkt);
        $("#nro_ot").val($(this).attr('ot'));
        $("#id_tkt").val(tkt);
        $('#modal-upload-foto').modal('show');
        if ($(this).attr('estado') == 7 ) {
            $('.btn-cerrar').removeClass('hidden');
        } else {
            $('.btn-cerrar').addClass('hidden');
        }
        $('.limpia-bg').removeClass('bg-primary');
        if((imgs != null) && (imgs.length > 0)){
            const myArr = imgs.split(",");
            myArr.forEach(function(word) {
                console.log(word);
                $('.fila_'+word).addClass('bg-primary');
            });
        }

        /* $.ajax({
            url: "{{ url('ots/datos_cierre') }}/"+tkt,
            type: "GET",
            dataType: "JSON",
            processData: false,
            contentType: false,

            success: function (data) {
                if (data.success == true){
                    //$("#fecha_llegada").val(data.datos.fecha_llegada);
                }
            }
        });*/
    });

    $(document).on('click', '.btn-cerrar', function() {
        var tkt = $("#id_tkt").val();
        $(".id_tkt").html(tkt);
        $("#nro_ot2").val($("#nro_ot").val());
        $("#id_tkt2").val(tkt);
        $('#modal-cerrar-ot').modal('show');

    });

    $('body').on('click', '#graba-cierre', function() {
        $('#graba-cierre').attr('disabled','disabled');
        var id = $('#nro_ot').val();
        var url = "{{ url('ots/cierre') }}/"+id
        var formElement = document.getElementById("form-cierre");
        var formData = new FormData(formElement);

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            cache:false,
            success: function(response) {
                $('#graba-cierre').removeAttr('disabled');
                var data = JSON.parse(response)
                if (( data.estado != null) && (data.estado == "OK")) {
                    $('#modal-cierre-ot').modal('hide');
                    $('.ot-'+id).html('Ejecutado');
                    //$('.cierre'+id).remove();
                    $('.image'+id).removeClass('hidden');
                    
                    bootbox.alert(data.msge);
                    location.reload();
                } else {
                    bootbox.alert('Ha ocurrido un error ...  No se cambió estado');
                }
            },
            error:function (jqXHR, exception) {
                $('#graba-cierre').removeAttr('disabled');
                let errores = "";
                obj = jqXHR.responseJSON.errors;
                Object.keys(obj).forEach(function(key) {
                  errores += obj[key];
                })
                bootbox.alert('Ha ocurrido un error ... '+ errores );
            }
        });
    });

    $('body').on('click', '#cerrar-ot', function() {
        $('#cerrar-ot').attr('disabled','disabled');
        var id = $('#nro_ot').val();
        var url = "{{ url('ots/cerrar_ot') }}/"+id
        var formElement = document.getElementById("form-cerrar");
        var formData = new FormData(formElement);
        if ($('#obs_cierre_ot').val() != "") {
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                cache:false,
                success: function(response) {
                    $('#cerrar-ot').removeAttr('disabled');
                    var data = JSON.parse(response)
                    if (( data.estado != null) && (data.estado == "OK")) {
                        $('#modal-cerrar-ot').modal('hide');
                        $('.cierre'+id).attr('estado',8);
                        $('.ot-'+id).html('Cerrado');
                        bootbox.alert(data.msge);
                        location.reload();
                    } else {
                        bootbox.alert('Ha ocurrido un error ...  No se cambió estado');
                    }
                },
                error:function (jqXHR, exception) {
                    $('#cerrar-ot').removeAttr('disabled');
                    let errores = "";
                    obj = jqXHR.responseJSON.errors;
                    Object.keys(obj).forEach(function(key) {
                      errores += obj[key];
                    })
                    bootbox.alert('Ha ocurrido un error ... '+ errores );
                }
            });
        } else {
            $('#cerrar-ot').removeAttr('disabled');
            bootbox.alert('No puede cerrar ot sin registrar una observación');
        }
        
    });


    $(document).on('click', '.fa-forward', function() {
        $('#modal-entrega-eq').modal('show');
        var tecnico = {{ @Auth::user()->id }};
        var cliente = $(this).attr("cliente");
        var servicio = $(this).attr("serv");
        var estacion = $(this).attr("estacion");
        var ot = $(this).attr("ot");
        var tkt = $(this).attr('tkt');
        $(".nro_ot").html(tkt);
        $(".el_id_ot").val(ot);
        $("#bodega_origen option[value="+ tecnico +"]").attr("selected",true);
        $('#bodega_origen').trigger("change");
        if (cliente != null) {
            $("#bodega_destino option[value=13]").attr("selected",true);
            $('#bodega_destino').trigger("change");
            $("#cliente option[value="+ cliente +"]").attr("selected",true);
            $('#cliente').trigger("change");
        } else if (estacion != null) {
            $("#bodega_destino option[value=18]").attr("selected",true);
            $('#bodega_destino').trigger("change");
            $("#estacion option[value="+ estacion +"]").attr("selected",true);
            $('#estacion').trigger("change");
        }
        if (servicio != null) {
            $("#servicio option[value="+ servicio +"]").attr("selected",true);
        }
        console.log("clicked");
            
    });

    function carga_foto(e){

        console.log(e.id);
        console.log(e.name);
        var num_ot = $('#nro_ot').val();
        var id_tipo = e.id;
        var fileArray = e.files;
        var form = $('#form-cierre')[0];
        var formData = new FormData(form);

        var html='<span class="text-muted loading circle fa-2x"></span>';
        $('#visor'+ id_tipo).html(html);

        // alert('ot: '+num_ot + ' tipo: '+id_tipo);
        console.log(form);
        var largo = fileArray.length;
        console.log(largo);
        // formData.enctype
        for (var i = 0; i < largo; i++) {
            console.log(i);
            formData.append('arr_fotos[]',e.files[i]);
            formData.append('num_ot',num_ot);
            formData.append('id_tipo',id_tipo);

            $.ajax({

                type: "POST",
                method: "POST",
                url: "{{url('/')}}/ots/subir_foto",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                dataType: "JSON",
                data: formData,
                tryCount: 0,
                retryLimit: 10,
                cache: false,
                contentType: false,
                processData: false,

                success: function(data) {
                    $('#visor'+ id_tipo).html(data.mensaje);
                    $('.fila_'+id_tipo).addClass('bg-primary');
                    console.log((i+1) + " " + data.mensaje);
                },
                error: function(xhr, textStatus, errorThrown ) {
                    if (textStatus == 'timeout') {
                        this.tryCount++;

                        if (this.tryCount <= this.retryLimit) {
                            //try again
                            $('#visor'+ id_tipo).html('Error al cargar archivo... intento ' +  tryCount + ' de: ' + retryLimit);
                            $.ajax(this);
                            return;
                        } else {
                            $('#visor'+ id_tipo).html('Error al cargar archivo... se agotaron los intentos ');
                        }
                        return;
                    }
                    if (xhr.status == 500) {
                        $('#visor'+ id_tipo).html('Error al cargar archivo... error de servidor');
                    } else if (xhr.status == 400) {
                        if ( (xhr.responseJSON != null) && (xhr.responseJSON.mensaje != null) ){
                            $('#visor'+ id_tipo).html('Error al cargar archivo...' + xhr.responseJSON.mensaje);
                        } else {
                            $('#visor'+ id_tipo).html('Error al cargar archivo...' + textStatus);
                        }
                    } else {
                        if ( xhr.responseJSON.mensaje != null ){
                            $('#visor'+ id_tipo).html('Error al cargar archivo...' + xhr.responseJSON.mensaje);
                        } else {
                            $('#visor'+ id_tipo).html('Error al cargar archivo... error desconocido');
                        }                    
                    }
                }
            });
        }
    }


    function check_entrega(e){
        let value = $(e).attr('attr');
        let checkado = 0;
        if (e.checked == true) {
            checkado = 1;
        }
        let csrf_token = "{{ csrf_token() }}";

        console.log("checked" + checkado);
        $.ajax({
            type: "GET",
            url: "{{ url('/otequipo/check_equipos') }}/"+value+"/"+checkado,
            dataType: "JSON",
            //data: form,
            cache: false,
            success: function (data) {
                console.log(data);
                if ((data.success != null) && (data.success == true)){
                    console.log("ok, checked");
                } else {
                    console.log("ok, no checked");
                }
            },
            error: function(xhr, textStatus, errorThrown ) {
                console.log(xhr);
            }
        });
    }

    function valor_cobro(id){
        let valor = $('#valor_'+id).val().replace(",", "").replace(".", "").replace("-", "");
        if ((valor == "") || (valor == null)){
            valor = 0;
        }
        let url = "{{ url('/ots_grabar_valor') }}";
        let form = {	_token: "{{ csrf_token() }}",
                        id_ot: id,
                        valor: valor,
                        _method: "POST"
                    };
        swal({
                title: "Confirma valor a cobrar ( $" + valor + " ) para esta Orden de Trabajo ?",
                text: "Confirmar cobro?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Si",
                cancelButtonText: "No",
                closeOnConfirm: true,
                allowOutsideClick: false
            }, function(isConfirm) {
                if (isConfirm) {
                    var dialoguito = bootbox.dialog({ message: '<div class="text-center"><i class="fa fa-spin fa-spinner"></i> Loading...</div>', closeButton: true });
                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: "JSON",
                        data: form,
                        success: function(response) {
                            dialoguito.modal('hide');
                            bootbox.alert(response.msge);
                        },
                        error:function (jqXHR, exception) {
                            dialoguito.modal('hide');
                            let errores = "";
                            console.log(jqXHR);
                            obj = jqXHR.responseJSON.errors;
                            Object.keys(obj).forEach(function(key) {
                                errores += obj[key];
                            });
                            bootbox.alert('Ha ocurrido un error '+ errores );
                        }
                    });
                } else {
                    console.log("cobro cancelado");
                }
        });

        
    }

    function change_cobrar(id){
        let cobrar = $('#cobrar_'+id).val();

        let url = "{{ url('/ots_grabar_cobrable') }}";
        let form = {	_token: "{{ csrf_token() }}",
                        id_ot: id,
                        cobrar: cobrar,
                        _method: "POST"
                    };
        
        swal({
                title: "Confirma cambio de estado cobrable para esta Orden de Trabajo ?",
                text: "Confirmar cambio?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Si",
                cancelButtonText: "No",
                closeOnConfirm: true,
                allowOutsideClick: false
            }, function(isConfirm) {
                if (isConfirm) {
                    var dialoguito = bootbox.dialog({ message: '<div class="text-center"><i class="fa fa-spin fa-spinner"></i> Loading...</div>', closeButton: true });
                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: "JSON",
                        data: form,
                        success: function(response) {
                            dialoguito.modal('hide');
                            bootbox.alert(response.msge);
                        },
                        error:function (jqXHR, exception) {
                            dialoguito.modal('hide');
                            let errores = "";
                            console.log(jqXHR);
                            obj = jqXHR.responseJSON.errors;
                            Object.keys(obj).forEach(function(key) {
                                errores += obj[key];
                            });
                            bootbox.alert('Ha ocurrido un error '+ errores );
                        }
                    });
                } else {
                    console.log("cambio cancelado");
                }
        });
    }

    function change_facturado(id){
        let facturado = $('#facturado_'+id).val();

        let url = "{{ url('/ots_grabar_facturado') }}";
        let form = {	_token: "{{ csrf_token() }}",
                        id_ot: id,
                        facturado: facturado,
                        _method: "POST"
                    };
        if(facturado == 1){
            swal({
                title: "Confirma cambio de estado facturado para esta Orden de Trabajo ?",
                text: "Ingrese número de factura ",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Si",
                cancelButtonText: "No",
                closeOnConfirm: true,
                allowOutsideClick: false,
                inputPlaceholder:'Ingrese numero de Factura' 
                
            }, function(inputValue) {
                    if (inputValue === false) return false;
                    if ((inputValue.trim() === "") && (facturado == 1)){
                        bootbox.alert('No se encontró el número de factura ');
                        return false;
                    }
                    var dialoguito = bootbox.dialog({ message: '<div class="text-center"><i class="fa fa-spin fa-spinner"></i> Loading...</div>', closeButton: true });
                    form.documento = inputValue;
                    console.log("Nice!  número de documento: " + inputValue);
                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: "JSON",
                        data: form,
                        success: function(response) {
                            dialoguito.modal('hide');
                            bootbox.alert(response.msge);
                        },
                        error:function (jqXHR, exception) {
                            dialoguito.modal('hide');
                            let errores = "";
                            console.log(jqXHR);
                            obj = jqXHR.responseJSON.errors;
                            Object.keys(obj).forEach(function(key) {
                                errores += obj[key];
                            });
                            bootbox.alert('Ha ocurrido un error '+ errores );
                        }
                    });
            });
        } else {
            swal({
                title: "Confirma cambio de estado facturado para esta Orden de Trabajo ?",
                text: "Confirma cambio a NO FACTURADO?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Si",
                cancelButtonText: "No",
                closeOnConfirm: true,
                allowOutsideClick: false
                
            }, function(isConfirm) {
                if (isConfirm) {
                    var dialoguito = bootbox.dialog({ message: '<div class="text-center"><i class="fa fa-spin fa-spinner"></i> Loading...</div>', closeButton: true });
                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: "JSON",
                        data: form,
                        success: function(response) {
                            dialoguito.modal('hide');
                            bootbox.alert(response.msge);
                        },
                        error:function (jqXHR, exception) {
                            dialoguito.modal('hide');
                            let errores = "";
                            console.log(jqXHR);
                            obj = jqXHR.responseJSON.errors;
                            Object.keys(obj).forEach(function(key) {
                                errores += obj[key];
                            });
                            bootbox.alert('Ha ocurrido un error '+ errores );
                        }
                    });
                }
            });
        }
        


    }

    function enviar_documento(id_factura) {

        var rvid=id_factura;

        swal({
            title: "Estas seguro de Enviar?",
            text: "Se Enviará un e-mail al cliente",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Sí, Enviar Documento!",
            cancelButtonText: "No, me arrepentí!",
            closeOnConfirm: true,
            closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    var dialogito = bootbox.dialog({ message: '<div class="text-center"><i class="fa fa-spin fa-spinner"></i> Loading...</div>', closeButton: true });
                    $.get("{{url('/')}}/facturacion/enviar_documento/"+rvid+"", function (response) {
                        let url = "{{ url('/ots_grabar_notificado') }}";
                        let form = {	_token: "{{ csrf_token() }}",
                                        id_ot: id,
                                        notificado: notificado,
                                        _method: "POST"
                                    };
                        swal("Exito!", "se ha enviado el documento exitosamente.", "success");

                        $.ajax({
                            url: url,
                            type: "POST",
                            dataType: "JSON",
                            data: form,
                            success: function(response) {
                                dialoguito.modal('hide');
                                bootbox.alert(response.msge);
                            },
                            error:function (jqXHR, exception) {
                                dialoguito.modal('hide');
                                let errores = "";
                                console.log(jqXHR);
                                obj = jqXHR.responseJSON.errors;
                                Object.keys(obj).forEach(function(key) {
                                    errores += obj[key];
                                });
                                bootbox.alert('Ha ocurrido un error al cambiar estado a notificado'+ errores );
                            }
                        });

                   });
                } else {
                    swal("Cancelado", "No se ha enviado odocumento", "error");
                }
            });
    }
    

    function cargarComentarios(ticket_id, crea, cliente, area) {
        console.log('idtiket: ' + ticket_id);
        $.ajax({
            type:'GET',
            dataType:'json',
            url:`{{ url('/') }}/ticket/${ticket_id}/resumen_historico`,

            success:function(data){

                let comentarios = data.comentarios;
                console.log('coment'+comentarios);
                let auditorias = data.auditorias;
                console.log('audit'+auditorias);
                if (cliente !== null) {
                    $('#encabezado_ticket').html('Id N° '+ ticket_id + ' ||  Creado Por: '+ crea + ' ||  Area: '+ area + ' || Cliente: '+cliente);
                } else{
                    $('#encabezado_ticket').html('Id N° '+ ticket_id + ' ||  Creado Por: '+ crea + ' ||  Area: '+ area );
                }

                let tabla_comentarios = `
                        <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>
                                        Fecha
                                    </th>
                                    <th>
                                        Usuario
                                    </th>
                                    <th>
                                        Area
                                    </th>
                                    <th>
                                        Comentario
                                    </th>
                                </tr>
                            </thead>
                        <tbody>`;
                    tabla_comentarios += '<tr><td></td><td></td><td></td><td></td></tr>';
                    comentarios.forEach(c => {
                        tabla_comentarios += `<tr><td>${c.created_at}</td><td>${c.usuario.nombre}</td><td>${c.usuario.area.nombre}</td><td>${c.comentario}</td></tr>`;
                    });
                tabla_comentarios += `</tbody></table></div>`;

                $('#tabla_comentarios').html(tabla_comentarios);


                /*tabla auditoria*/
                let tabla_auditoria = `
                        <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>
                                        Fecha
                                    </th>
                                    <th>
                                        Evento
                                    </th>
                                    <th>
                                        Usuario
                                    </th>
                                    <th>
                                        Comentario
                                    </th>
                                </tr>
                            </thead>
                            <tbody>`;
                    auditorias.forEach(c => {
                        tabla_auditoria += `<tr><td>${c.created_at}</td><td>${c.ticket_auditoria_evento.nombre}</td><td>${c.usuario.nombre}</td><td>${c.comentario}</td></tr>`;
                });
                tabla_auditoria += `</tbody></table></div>`;

                $('#tabla_auditoria').html(tabla_auditoria);

                $('#myModal_historial').modal('show');


            }

        });
    }
</script>
@include('ticket_ot.entregas.jss')
@stop