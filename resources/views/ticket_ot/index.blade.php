@extends('layouts.app')
@section('title', 'Listado de OTs')
@section('content')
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

	<table class="table table-bordered">
		<tr>
			<th> Ticket </th>
			<th> Cliente </th>
			<th> Servicio </th>
			<th> Fecha Visita </th>
			<th> Técnico </th>
			<th> Trabajos </th>
			<th> Equipos </th>
			<th> Estado </th>
			<th> Opciones </th>
		</tr>
		@foreach ($data as $row)
		<tr>
			<td> {{ @$row->tickets->id }} </td>
			<td> {{ @$row->tickets->clientes->nombre }} </td>
			<td> {{ @$row->tickets->servicios->Codigo }} </td>
			<td> {{ @$row->tickets->fecha_visita }} </td>
			<td> {{ @$row->tickets->tecnico->nombre }} </td>
			<td> {{ @$row->ticket_ot_detalle->count() }} <i class="detalle fa fa-eye" attr="{{ $row->id }}"></i> </td>
			<td> {{ @$row->ticket_ot_equipo->count() }} <i class="equipos fa fa-eye" attr="{{ $row->id }}"></i> </td>
			<td class="ot-"{{ $row->id }}> {{ @$row->ticket_estado->nombre }} </td>
			<td>
				<a class="btn btn-info btn-sm fa fa-eye" href="{{ route('ots.show', $row->id) }}" target=”_blank” title="VER"></a>
				<a class="btn btn-success btn-sm fa fa-comments" attr="{{ $row->tickets->id }}" title="COMENTARIOS"></a>
				<a class="btn btn-warning btn-sm fa fa-edit" href="{{ route('ots.edit', $row->id) }}" title="EDITAR"></a>
				<a class="btn btn-warning btn-sm fa fa-cog cierre{{ $row->id }}" attr="{{ $row->tickets->id }}" ot="{{ $row->id }}"  title="CERRAR OT"></a>
			</td>
		</tr>
		@endforeach
	</table>
	{!! $data->links() !!}
	<p class="text-center text-primary"><small> -- . -- </small></p>

</div>
@endsection

@section('mijava')
<script type="text/javascript">
//ver servicios del modulo /clientes/listaCliente.blade.php
    $(document).on('click', '.detalle', function() {
        $('#modal-trabajos').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".nro_ot").html(id);

        var url = "{{ url('ots/trabajos') }}/"+id;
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
    });

    $(document).on('click', '.equipos', function() {
        $('#modal-equipos').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".nro_ot").html(id);

        var url = "{{ url('ots/equipos') }}/"+id;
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
	                    { data: 'cantidad', name: 'cantidad', width: '80% !important' },
	                    { data: 'equipo_id', name: 'equipo_id', width: '20% !important'},
	                 ],
	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
	    });
    });

    $(document).on('click', '.fa-comments', function() {
        $('#modal-comentarios').modal('show');
        // parametros para armar la data table
        var id = $(this).attr('attr');
        $(".nro_tkt").html(id);

        var url = "{{ url('ots/comentarios') }}/"+id;
        tablita = $('#tabla_ver_comentarios').DataTable({
        	"autoWidth": false,
        	"destroy": true,
        	"paging": true,
    		"searching": true,
	        "processing": true,
	        "serverSide": false,
	        "order": [[0, 'desc']],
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
        $("#nro_ot").val($(this).attr('ot'));
    	$("#id_tkt").val($(this).attr('attr'));
        $('#modal-cierre-ot').modal('show');
    });

    $('body').on('click', '#graba-cierre', function() {
        var id = $('#nro_ot').val();
        var url = "{{ url('ots/cierre') }}/"+id
        var csrf_token = "{{ csrf_token() }}";
        var form = {
            _method: "PATCH",
            _token: csrf_token,
            ticket_id: $('#id_tkt').val(),
            fecha_salida: $('#fecha_salida').val(),
            hora_salida: $('#hora_salida').val(),
            fecha_llegada: $('#fecha_llegada').val(),
            hora_llegada: $('#hora_llegada').val(),
            observaciones: $('#observaciones').val(),
        };

        $.ajax({
            url: url,
            type: 'PATCH',
            data: form,
            success: function(response) {
                var data = JSON.parse(response)
                if (( data.estado != null) && (data.estado == "OK")) {
                    $('#modal-cierre-ot').modal('hide');
                    bootbox.alert('OT y Ticket cerrados correctamente . E-mail enviado a ' + data.email);
                    $('.ot-'+id).html('Cerrado');
                    $('.cierre'+id).remove();
                } else {
                    bootbox.alert('Ha ocurrido un error :-(  No se cambió estado');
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

</script>
@stop