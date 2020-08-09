@extends('layouts.app')
@section('content')
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-9">
			<h2 class="text-center">Editar Recorrido "{{  $data->numero ." " .$data->nombre }}" </h2>
		</div>
		<div class="col-lg-3">
			<a class="btn btn-link" href="{{ route('recorridos.index') }}"> Volver </a>
		</div>
	</div>

	<hr class="hr-sin-top">

	@include('layouts.message')

	<form action="{{ route('recorridos.update',$data->id) }}" method="POST">
		@csrf
		@method('PUT')
		<div class="row">
			<div class="col-xs-12 col-sm-7 col-md-7">
				<div class="row">
					<div class="col-xs-12 col-sm-4 col-md-4">
						<div class="form-group">
							<strong>* Empresa:</strong>
							<select name="empresas_id" class="form-control empresas_id">
		                        <option value="">-Seleccione-</option>
		                        @foreach($empresas as $fila )
		                            <option value="{{$fila->id}}" {{ $data->empresas_id == $fila->id ? 'selected' : '' }}>{{$fila->nombre}}</option>
		                        @endforeach
		                    </select>
						</div>
					</div>
					<div class="col-xs-12 col-sm-7 col-md-7">
						<div class="form-group">
							<strong>* Sectores:</strong>
							<select name="sectores[]" class="form-control sectores" multiple="multiple">
		                        <option value="">-Seleccione-</option>
		                        @foreach($sectores as $fila )
		                            <option value="{{$fila->id}}" {{ in_array($fila->id, $sectores_rec) ? 'selected' : '' }}> {{ $fila->nombre }} </option>
		                        @endforeach
		                    </select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-5 col-sm-4 col-md-4">
						<div class="form-group">
							<strong>* Número Recorrido:</strong>
							<input type="text" name="numero" value="{{ $data->numero }}" class="form-control" placeholder="Número Recorrido">
						</div>
					</div>
					<div class="col-xs-7 col-sm-7 col-md-7">
						<div class="form-group">
							<strong>* Nombre:</strong>
							<select name="recorrido_nombres_id" class="form-control recorrido_nombres_id">
		                        <option value=""> - - - </option>
		                        @foreach($recorrido_nombres as $fila )
		                            <option value="{{$fila->nombre}}" {{ $data->nombre == $fila->nombre ? 'selected' : '' }}> {{$fila->nombre}} </option>
		                        @endforeach
		                    </select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-12">
						<div class="form-group">
							<strong>Descripción:</strong>
							<input type="text" name="descripcion" value="{{ old('descripcion') }}" class="form-control" placeholder="Descripción">
						</div>
					</div>
				</div>
			</div>

			<div class="col-xs-12 col-sm-5 col-md-5">
				<p> <b>Horarios del Recorrido </b>( hora en formato 24 horas, ej 17:30)</p>
				@php ( $filas_visibles = $recorridos->count() )
				@php ( $x = 0 )
				@foreach ($recorridos as $value)
					<div class="row d-flex" id="recorrido{{ $x }}">
						<div class="col-xs-6 col-sm-4 col-md-4">
							<div class="form-group sin-bottom">
								@if ($x == 0)
									<strong>* Tipo Recorrido:</strong>
								@endif
								<select name="tipo_recorridos[{{ $x }}]" class="form-control">
			                        <option value="">-Seleccione-</option>
			                        @foreach($tipo_recorridos as $fila )
			                            <option value="{{$fila->id}}" {{ $value->tipo_recorridos_id == $fila->id ? 'selected' : '' }}>{{$fila->nombre}}</option>
			                        @endforeach
			                    </select>
							</div>
						</div>
						<div class="col-xs-5 col-sm-4 col-md-4">
							<div class="form-group sin-bottom">
								@if ($x == 0)
									<strong>* Hora:</strong>
								@endif
								<input type="text" name="hora_inicio[{{ $x }}]" value="{{ date("H:i", strtotime($value->hora_inicio)) }}" class="form-control">
								<input type="hidden" name="recorrido[{{ $x }}]" value="{{ $value->id }}" class="form-control">
							</div>
						</div>
						<div class="col-xs-6 col-sm-3 col-md-3">
							<div class="form-group sin-bottom">
								@if ($x == 0)
									<strong>* Turno:</strong>
								@endif
								<select name="turno[{{ $x }}]" class="form-control">
									<option value="dia" {{ $value->turno == 'dia' ? 'selected' : '' }} >día</option>
									<option value="tarde" {{ $value->turno == 'tarde' ? 'selected' : '' }}>tarde</option>
									<option value="noche" {{ $value->turno == 'noche' ? 'selected' : '' }}>noche</option>
								</select>
							</div>
						</div>
						<div class="col-xs-5 col-sm-1 col-md-1">
							@if ($x == 0)
								<strong><br></strong>
							@endif
							@if ( ($x+1) >= $filas_visibles )
								<div class="btn btn-success mas" id="mas-{{$x}}" fila="{{$x}}">
									+
								</div>
							@endif
						</div>
					</div>
					@php ( $x++ )
				@endforeach

				@for ($i = $x; $i < 10; $i++)
					<div class="row d-none" id="recorrido{{ $i }}">
						<div class="col-xs-6 col-sm-4 col-md-4">
							<div class="form-group sin-bottom">
								@if ($i == 0)
									<strong>* Tipo Recorrido:</strong>
								@endif
								<select name="tipo_recorridos[{{ $i }}]" class="form-control">
			                        <option value="">-Seleccione-</option>
			                        @foreach($tipo_recorridos as $fila )
			                            <option value="{{$fila->id}}" {{ old('tipo_recorridos.'.$i) == $fila->id ? 'selected' : '' }}>{{$fila->nombre}}</option>
			                        @endforeach
			                    </select>
							</div>
						</div>
						<div class="col-xs-5 col-sm-4 col-md-4">
							<div class="form-group sin-bottom">
								@if ($i == 0)
									<strong>* Hora:</strong>
								@endif
								<input type="text" name="hora_inicio[{{ $i }}]" value="{{ old('hora_inicio.'.$i) }}" class="form-control" placeholder="Ej: 10:45">
							</div>
						</div>
						<div class="col-xs-6 col-sm-3 col-md-3">
							<div class="form-group sin-bottom">
								@if ($i == 0)
									<strong>* Turno:</strong>
								@endif
								<select name="turno[{{ $i }}]" class="form-control">
									<option value="dia" {{ old('turno.'.$i) == 'dia' ? 'selected' : '' }} >día</option>
									<option value="tarde" {{ old('turno.'.$i) == 'tarde' ? 'selected' : '' }}>tarde</option>
									<option value="noche" {{ old('turno.'.$i) == 'noche' ? 'selected' : '' }}>noche</option>
								</select>
							</div>
						</div>
						<div class="col-xs-5 col-sm-1 col-md-1">
							@if ($i == 0)
								<strong><br></strong>
							@endif
							<div class="btn btn-success mas" id="mas-{{$i}}" fila="{{$i}}">
								+
							</div>
						</div>
					</div>
				@endfor
			</div>
		</div>
		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12 text-center">
				<button type="submit" class="btn btn-primary">Modificar</button>
			</div>
		</div>
	</form>
</div>
<p class="text-center text-primary"><small> --.-- </small></p>
@endsection

@section('csss')
	<style type="text/css">
        .sin-bottom{ margin-bottom: 0.2rem !important; }

    </style>
@stop

@section('jotaese')
	<script type="text/javascript">
	    $(document).ready(function() {
	    	$('.sectores').select2();
	    	$('.empresas_id').select2();
	    	$('.recorrido_nombres_id').select2({
				tags: true,
				selectOnClose: true,

				//Allow manually entered text in drop down.
				createSearchChoice: function (term, data) {
					if ($(data).filter(function () {
						return this.text.localeCompare(term) === 0;
					}).length === 0) {
						return { id: term, text: term };
					}
				},
	    	});

	    	$('.mas').click(function(e){
	    		let fila = $(e.target).attr('fila');
	    		let sigue = parseInt(fila) + 1;
	    		let campo1 = document.getElementById('recorrido'+fila);
	    		let campo2 = document.getElementById('recorrido'+sigue);
	    		let campo3 = document.getElementById('mas-'+sigue);
	    		$(this).removeClass("d-flex").addClass("d-none");
	    		campo2.classList.remove("d-none");
		    	campo2.classList.add("d-flex");
		    	console.log(sigue);
		    	if (sigue > 8){
	    			campo3.classList.remove("d-flex");
		    		campo3.classList.add("d-none");
	    		}
	    	});

	    });
	</script>
@stop