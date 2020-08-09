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
	
	<table class="table table-bordered">
		<tr>
			<th> Ticket </th>
			<th> Cliente </th>
			<th> Servicio </th>
			<th> Fecha Visita </th>
			<th> Técnico </th>
			<th> Trabajos </th>
			<th> Equipos </th>
			<th> Opciones </th>
		</tr>
		@foreach ($data as $row)
			<tr>
				<td> {{ @$row->tickets->id }} </td>
				<td> {{ @$row->tickets->clientes->nombre }} </td>
				<td> {{ @$row->tickets->servicios->Codigo }} </td>
				<td> {{ @$row->tickets->fecha_visita }} </td>
				<td> {{ @$row->tickets->tecnico->nombre }} </td>
				<td> {{ @$row->ticket_ot_detalle->count() }} <i class="detalle fa fa-eye" attr="{{$row->id}}"></i> </td>
				<td> {{ @$row->ticket_ot_equipo->count() }} <i class="equipos fa fa-eye" attr="{{$row->id}}"></i> </td>
				<td>
					<a class="btn btn-info btn-sm" href="{{ route('ots.show',$row->id) }}">Ver</a>
					<a class="btn btn-primary btn-sm" href="{{ route('ots.update',$row->id) }}">Editar OT</a>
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
        $("#nro_ot").val(id);

        var url = "{{ url('ots/trabajos') }}/"+id;
        tablita = $('#tabla_ver_trabajos').DataTable({
        	"autoWidth": false,
        	"destroy": true,
        	"paging": true,
    		"searching": true,
	        "processing": true,
	        "serverSide": false,
	        "order": [[1, 'asc']],
	        "dom": '<"html5buttons"B>lTfgitp',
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
        $("#nro_ot").val(id);

        var url = "{{ url('ots/equipos') }}/"+id;
        tablita = $('#tabla_ver_equipos').DataTable({
        	"autoWidth": false,
        	"destroy": true,
        	"paging": true,
    		"searching": true,
	        "processing": true,
	        "serverSide": false,
	        "order": [[1, 'asc']],
	        "dom": '<"html5buttons"B>lTfgitp',
	        "ajax": url,
	        "columns": [
	                    { data: 'cantidad', name: 'cantidad', width: '80% !important' },
	                    { data: 'equipo_id', name: 'equipo_id', width: '20% !important'},
	                 ],
	        "language": {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
	    });
    });
</script>
@stop