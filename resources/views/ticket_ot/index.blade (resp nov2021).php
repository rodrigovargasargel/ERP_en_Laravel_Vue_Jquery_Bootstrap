@extends('layouts.app')
@section('title', 'Listado de OTs')
@section('content')
<link href="{{ asset('css/plugins/carousel/owl.carousel.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/owl.theme.css') }}" rel="stylesheet">
<link href="{{ asset('css/plugins/carousel/magnific-popup.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/plugins/carousel/animate.css') }}" rel="stylesheet">
<!-- <link href="{{ asset('css/plugins/carousel/style.css') }}" rel="stylesheet">  -->
<style type="text/css">.bg-info { background-color:#98bfbf; color:#ffffff;}</style>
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

    @if ((@Auth::user()->tipo_usuario ==1)|| (@Auth::user()->tipo_usuario ==0))
        @include('ticket_ot.modal_cerrar_ot')
    @endif

    @include('ticket_ot.entregas.form_equipos')

    <div  class="table-responsive">
        @if (@Auth::user()->nivel !=0)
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
                        <th class="table-success"> Estado </th>
                        <th class="table-success"> Opciones </th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($data as $row)

                    @php($lat_serv  = @$row->Latitud)
                    @php($long_serv = @$row->Longitud)
                    @php($lat_fact  = @$row->latitud2)
                    @php($long_fact = @$row->longitud2)

                    <tr>
                        <td> {{ @$row->ticket_id }}
                            <a class="fa fa-eye" href="{{ route('ots.show', $row->id) }}" target=”_blank” title="VER"></a>
                        </td>
                        <td>{{@$row->nombre_tipo}}</td>
                        <td> {{ @$row->cliente}} </td>
                        <td>  @if (@$row->Conexion == "")
                                {{ @$row->Codigo }} @else {{ @$row->Conexion }} @endif</td>
                        <td> {{ @$row->fecha_visita }} </td>
                        <td> {{ @$row->updated_at }} </td>
                        <td> {{ @$row->tecnico }} </td>
                        <td> {{ @$row->detalles }} <i class="detalle fa fa-eye" tkt="{{@$row->ticket_id}}" attr="{{ $row->id }}"></i> </td>

                        <td> {{ @$row->equipos }} <i class="equipos fa fa-eye" tkt="{{@$row->ticket_id}}" attr="{{ $row->id }}"></i> |
                            <span class="btn-xs fa fa-forward text-info" ot="{{ @$row->id }}" tkt="{{@$row->ticket_id}}" tecnico="{{ @$row->tecnico_id }}" cliente="{{ @$row->cliente_id }}" serv="{{ @$row->servicios_id }}" title="Entrega de Equipos"></span>
                        </td>

                        <td class="ot-{{ $row->id }}"> <span class="{{ @$row->badgesName() }}"> {{ @$row->estado }} </span>  </td>
                        <td>
                            @if (($lat_serv != null) && ($lat_serv != ''))
                                <a class="btn-sm fa fa-globe" href="https://www.google.es/maps?q={{$lat_serv}},{{$long_serv}}" target=”_blank” title="COORDENADAS"></a>
                            @elseif (($lat_fact != null) && ($lat_fact != ''))
                                <a class="btn-sm fa fa-globe" href="https://www.google.es/maps?q={{$lat_fact}},{{$long_fact}}" target=”_blank” title="COORDENADAS"></a>
                            @endif

                            <!--<a class="btn-sm fa fa-comments" attr="{{ $row->ticket_id }}" title="COMENTARIOS" crea="{{ @$row->crea }}" area="{{ @$row->area }}" cli="{{ @$row->cliente }}" est="{{ @$row->estacion }}" fecha="{{ @$row->fecha_visita }}" tech="{{ @$row->tecnico }}" ></a>-->
                                <a href="#" onclick="cargarComentarios({{$row}})"><i class="fa fa-comment   text-danger" title="Comentarios"></i>  </a>
                            @if ($row->estado_id < 8)
                                <a class="btn-sm fa fa-edit" href="{{ route('ots.edit', $row->ticket_id) }}" title="EDITAR"></a>
                            @endif

                            @if ($row->estado_id != 8)
                                <a class="btn-sm fa fa-cog cierre{{ $row->id }}" attr="{{ @$row->ticket_id }}" ot="{{ $row->id }}" estado="{{ $row->estado_id }}" title="CERRAR OT"></a>
                            @endif
                            @if ($row->estado_id > 3)
                                @php ($img_array = [])
                                @php ($ticket_images = $ticket_img->where('ticket_ot_id',$row->id ))
                                @foreach ($ticket_images as $item)
                                    @php (array_push($img_array, $item->tipo_imagen))
                                @endforeach
                                <a class="btn-sm fa fa-cloud-upload upload-foto upload{{ $row->id }}" attr="{{ @$row->ticket_id }}" imgs="{{implode(',', $img_array)}}" ot="{{ $row->id }}" estado="{{ $row->estado_id }}" title="SUBIR FOTO"></a>
                            @endif

                            @if($row->imagenes > 0)
                                <a class="btn-sm fa fa-file-image-o images" href="{{ route('ots.imagenes', $row->id) }}" target=”_blank”  title="IMAGENES OT"></a>
                            @else
                                <a class="btn-sm fa fa-file-image-o images hidden image{{ $row->id }}" href="{{ route('ots.imagenes', $row->id) }}" target=”_blank”  title="IMAGENES OT"></a>
                            @endif

                        </td>
                    </tr>
                @endforeach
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
                    <th class="table-success"> Estado </th>
                </tr>
                </thead>
                <tbody>
                @foreach ($data as $row)

                    @php($lat_serv  = @$row->Latitud)
                    @php($long_serv = @$row->Longitud)
                    @php($lat_fact  = @$row->latitud2)
                    @php($long_fact = @$row->longitud2)

                    <tr>
                        <td> {{ @$row->ticket_id }}
                            <a class="text-warning fa fa-file-pdf-o fa-2x" href="{{ route('ots.show', $row->id) }}" target=”_blank” title="VER"></a>
                        </td>

                        <td>
                            @if (($lat_serv != null) && ($lat_serv != ''))
                                <a class="btn-sm fa fa-globe fa-2x" href="https://www.google.es/maps?q={{$lat_serv}},{{$long_serv}}" target=”_blank” title="COORDENADAS"></a>
                            @elseif (($lat_fact != null) && ($lat_fact != ''))
                                <a class="btn-sm fa fa-globe fa-2x" href="https://www.google.es/maps?q={{$lat_fact}},{{$long_fact}}" target=”_blank” title="COORDENADAS"></a>
                            @endif

                            <!--<a class="text-info btn-sm fa fa-comments fa-2x" attr="{{ $row->ticket_id }}" title="COMENTARIOS" crea="{{ @$row->crea }}" area="{{ @$row->area }}" cli="{{ @$row->cliente }}" est="{{ @$row->estacion }}" fecha="{{ @$row->fecha_visita }}" tech="{{ @$row->tecnico }}" ></a>-->
                                <a href="#" onclick="cargarComentarios({{$row}})"><i class="fa fa-comment   text-danger" title="Comentarios"></i>  </a>
                            @if (($row->estado_id < 7)&&(@Auth::user()->nivel !=1))
                                <a class="btn-sm fa fa-edit" href="{{ route('ots.edit', $row->ticket_id) }}" title="EDITAR"></a>
                            @endif

                            @if ($row->estado_id != 8)
                                <a class="text-danger btn-sm fa fa-cog fa-2x cierre{{ $row->id }}" attr="{{ @$row->ticket_id }}" ot="{{ $row->id }}" estado="{{ $row->estado_id }}" title="CERRAR OT"></a>
                            @endif

                            @if ($row->estado_id > 3)
                                @php ($img_array = [])
                                @php ($ticket_images = $ticket_img->where('ticket_ot_id',$row->id ))
                                @foreach ($ticket_images as $item)
                                    @php (array_push($img_array, $item->tipo_imagen))
                                @endforeach
                                <a class="btn-sm fa fa-cloud-upload fa-2x upload-foto upload{{ $row->id }}" attr="{{ @$row->ticket_id }}" imgs="{{implode(',', $img_array)}}" ot="{{ $row->id }}" estado="{{ $row->estado_id }}" title="SUBIR FOTO"></a>
                            @endif

                            @if($row->imagenes > 0)
                                <a class="btn-sm fa fa-file-image-o images fa-2x" href="{{ route('ots.imagenes', $row->id) }}" target=”_blank”  title="IMAGENES OT"></a>
                            @else
                                <a class="btn-sm fa fa-file-image-o fa-2x images hidden image{{ $row->id }}" href="{{ route('ots.imagenes', $row->id) }}" target=”_blank”  title="IMAGENES OT"></a>
                            @endif
                        </td>

                        <td> {{ @$row->cliente}} </td>
                        <td>{{@$row->nombre_tipo}}</td>
                        <td> {{ @$row->fecha_visita }} </td>
                        <td> {{ @$row->tecnico }} </td>
                        <td class="ot-{{ $row->id }}"> <span class="{{ @$row->badgesName() }}"> {{ @$row->estado }} </span>  </td>

                    </tr>
                @endforeach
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
            pageLength: 50,
            pagingType: "full_numbers",
            responsive: true,
            order: [[4, "desc"]],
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
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        var l = $( '.ladda-button' ).ladda();

        $('.modal:has(.carousel)').on('shown', function() {
          var $carousel = $(this).find('.carousel');

          if ($carousel.data('carousel') && $carousel.data('carousel').sliding) {
            $carousel.find('.active').trigger($.support.transition.end);
          }
        })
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
                    bootbox.alert('Ha ocurrido un error :-(  No se cambió estado');
                }
            },
            error:function (jqXHR, exception) {
                $('#graba-cierre').removeAttr('disabled');
                let errores = "";
                obj = jqXHR.responseJSON.errors;
                Object.keys(obj).forEach(function(key) {
                  errores += obj[key];
                })
                bootbox.alert('Ha ocurrido un error :-( '+ errores );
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
                        bootbox.alert('Ha ocurrido un error :-(  No se cambió estado');
                    }
                },
                error:function (jqXHR, exception) {
                    $('#cerrar-ot').removeAttr('disabled');
                    let errores = "";
                    obj = jqXHR.responseJSON.errors;
                    Object.keys(obj).forEach(function(key) {
                      errores += obj[key];
                    })
                    bootbox.alert('Ha ocurrido un error :-( '+ errores );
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
function cargarComentarios(ticket){
    console.log(ticket);
    console.log('idtiket: ',ticket.ticket_id);
    $.ajax({
        type:'GET',
        dataType:'json',
        url:`{{ url('/') }}/ticket/${ticket.ticket_id}/resumen_historico`,

        success:function(data){

            let encabezado;
            let comentarios = data.comentarios;
            console.log('coment'+comentarios);
            let auditorias = data.auditorias;
            console.log('audit'+auditorias);
            if (ticket.cliente !== null) {
                $('#encabezado_ticket').html('Id N° '+ticket.ticket_id + ' ||  Creado Por: '+ticket.crea + ' ||  Area: '+ticket.area + ' || Cliente: '+ticket.cliente);
            }
            else{
                $('#encabezado_ticket').html('Id N° '+ticket.ticket_id + ' ||  Creado Por: '+ticket.crea + ' ||  Area: '+ticket.area );
            }

            let tabla_comentarios = `
                    <div class="table-responsive">
                    <table class="table table-bordered">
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
            tabla_comentarios += '<tr><td></td><td></td><td></td><td></td></tr>'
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
};
</script>
@include('ticket_ot.entregas.jss')
@stop