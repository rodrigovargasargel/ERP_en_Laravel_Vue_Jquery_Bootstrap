
@extends('layouts.app')
@section('title', 'Cliente')
@section('content')

<div id="container" class="effect aside-float aside-bright mainnav-sm">
	<div class="containerHeader"></div>
	<div class="boxed">
		<div id="content-container">
			<div id="page-title" style="padding-right: 25px;">
			</div>
			<br>
			<ol class="breadcrumb">
				<li><a href="#">Inicio</a></li>
				<li class="active">Información de Clientes</li>
			</ol>
			<div id="page-content">
				<div class="row">
					<div class="panel">
						<!--Panel heading-->
						<div class="panel-heading">
							<h1 class="text-center">Cliente: <small> {{$cliente->nombre}}   RUT: {{ $cliente->rut }}-{{ $cliente->dv }}</small></h1>
							<input type="hidden" id="id-c" value="{{$cliente->id}}" class="form-control">
						</div>
						<hr>

						<div class="callout callout-primary col-md-5">
							@include('clientes.resumen.info-comercial')
						</div>
						<div class="callout callout-success col-md-6">
							@include('clientes.resumen.info-contacto')
						</div>
					</div>
				</div>
				<!--
				<hr>
				<div class="row">
					<div class="panel">
						<div class="panel-body">
							<div class="data_contactos">
								<h4 class="text-center">Contactos del cliente</h4>
								<table class="table table-responsive table-striped" id="tabla_ver_contactos">
								    <thead>
								        <tr>
								            <th>Nombre</th>
								            <th>Tipo</th>
								            <th>Correo</th>
								            <th>Teléfono</th>
								            <th>Opciones</th>
								        </tr>
								    </thead>
								</table>
							</div>
						</div>
					</div>
				</div> -->
			</div>
		</div>
	</div>
</div>
@endsection
@section('mijava')

	<script>
		//ver los contactos del cliente
    $(document).ready( function () {
        var id = $('#id-c').val();
        var url = "{{ url('contactos/lista') }}/"+id;
        /*tabla2 = $('#tabla_ver_contactos').DataTable({
        	destroy: true,
        	paging: false,
    		searching: false,
	        processing: true,
	        serverSide: false,
	        order: [[1, 'asc']],
	        ajax: url,
	        columns: [
	                    { data: 'contacto', name: 'contacto' },
	                    { data: 'tipo_contacto', name: 'tipo_contacto' },
	                    { data: 'correo', name: 'correo' },
	                    { data: 'telefono', name: 'telefono' },
	                    { data: 'action', name: 'action', orderable: false, searchable: false}
	                 ],
	        language: {url: 'json/lenguaje_tata_table.json'},
	    });*/
    });
	</script>
@endsection