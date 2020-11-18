<div class="modal" role="dialog" id="modalCreaClientes">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<div class="row">
					<div class="col-md-12">
						<h3>Crear Nuevo Cliente</h3><br>
					</div>
				</div>
			</div>

			<div class="modal-body">
				<form id="insertCliente" name="frmCliente" method="post" action="{{ url('/guardar_cliente') }}">
					{{csrf_field()}}
					<div class="row">
						<div class="col-md-3 form-group">
							<label>Tipo de Cliente</label>
							<select name="tipo_cliente" class="form-control TipoCliente" data-live-search="true" validate="not_null">
								<option value="">-- Seleccione --</option>
								@foreach ($tipos_cliente as $row )
                                    <option value="{{$row->id}}" {{ old('tipo_cliente') == $row->id ? 'selected' : '' }}>{{$row->nombre}}</option>
                                @endforeach
							</select>
						</div>
						<div class="col-md-3 form-group">
							<label>Tipo de Pago</label>
							<select name="tipo_pago_bsale_id" class="form-control TipoPago" data-live-search="true" validate="not_null">
								<option value="">-- Seleccione --</option>
								@foreach ($tipos_pago as $row )
                                    <option value="{{$row->id}}" {{ old('tipo_pago_bsale_id') == $row->id ? 'selected' : '' }}>{{$row->nombre}}</option>
                                @endforeach
							</select>
						</div>
						<div class="col-md-3 form-group">
							<div class="checkbox" style="margin: 18px auto">
								<input type="checkbox" name="posee_pac" id="pac" value="1" {{ (old('posee_pac') !== null) ? 'checked' : '' }}>
								<label for="posee_pac">Posee PAC</label>
								<br>
								<input type="checkbox" name="posee_prefactura" id="prefactura" value="1" {{ (old('posee_prefactura') !== null) ? 'checked' : '' }}>
								<label for="posee_prefactura">Posee Prefactura</label>
							</div>
						</div>
						<div class="col-md-2 form-group">
							<label>Rut</label>
							<input id="rut_c" name="rut_c" class="form-control" validate="not_null" value="{{old('rut_c')}}">
						</div>
						<div class="col-md-1 form-group">
							<label>Dv</label>
							<input id="dv_c" name="dv_c" class="form-control" validate="not_null" value="{{old('dv_c')}}" readonly="readonly">
						</div>
					</div>
					<div class="row">
						<div class="col-md-2 form-group">
							<label>Clase Cliente</label>
							<select name="clase_cliente" class="form-control ClaseCliente" data-live-search="true" validate="not_null">
								<option value="">-- Seleccione --</option>
								@foreach ($clase_cliente as $row )
                                    <option value="{{$row->id}}" {{ old('clase_cliente') == $row->id ? 'selected' : '' }}>{{$row->nombre}}</option>
                                @endforeach
							</select>
						</div>
						<div class="col-md-3 form-group">
							<label> Razón social / Cliente</label>
							<input name="nombre" id="r_social"  class="form-control" value="{{old('nombre')}}" validate="not_null">
						</div>
						<div class="col-md-3 form-group">
							<label>Alias</label>
							<input name="alias" id="alias" class="form-control" value="{{old('alias')}}" >
						</div>
						<div class="col-md-4 form-group">
							<label>Dirección Comercial</label>
							<input name="direccion" id="direccion" class="form-control" validate="not_null" value="{{old('direccion')}}"></textarea>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4 form-group">
							<label>Giro</label>
							<div class="input-group">
								<select id="Giro" name="giro" class="form-control " data-live-search="true" validate="not_null">
									<option value="">-- Seleccione --</option>
									@foreach ($giros as $row )
                                        <option value="{{$row->nombre}}" {{ old('giro') == $row->nombre ? 'selected' : '' }}>{{$row->nombre}}</option>
                                    @endforeach
								</select>
							</div>
						</div>
						<div class="col-md-4 form-group">
							<label>Región</label>
							<select id="region" name="region" class="form-control" >
								<option value="">-- Seleccione --</option>
								@foreach ($regiones as $row )
                                    <option value="{{$row->id}}" {{ old('region') == $row->id ? 'selected' : '' }}>{{$row->nombre}}</option>
                                @endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Ciudad</label>
							<select id="ciudad" name="ciudad" class="form-control" data-live-search="true" validate="not_null">
								<option value="">-- Ciudad -- </option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 form-group">
							<label>Nombre Contacto</label>
							<div class="input-group">
								<input name="contacto" id="contacto" class="form-control" value="{{old('contacto')}}" >
							</div>
						</div>
						<div class="col-md-3 form-group">
							<label>Tipo de Contacto</label>
						    <select class="form-control" name="tipo_contacto" id="TipoContacto"  data-live-search="true" data-container="body">
						        @foreach ($tipo_contactos as $row )
						            <option value="{{$row->id}}" {{ old('tipo_contacto') == $row->id ? 'selected' : '' }}>{{$row->nombre}}</option>
						        @endforeach
						    </select>
						</div>
						<div class="col-md-3 form-group">
							<label>Teléfono</label>
							<input name="telefono" id="telefono" class="form-control" value="{{old('telefono')}}" >
						</div>
						<div class="col-md-3 form-group">
							<label>Correo</label>
							<input name="correo" id="correo" class="form-control" value="{{old('correo')}}" validate="email">
						</div>
					</div>
					<div class="row">
						<div class="col-md-9 form-group">
							<label>Notas</label>
							<input name="comentario" class="form-control" value="{{old('comentario')}}"></textarea>
						</div>
						<div class="col-md-3 form-group">
							<br>
							<button name ="guardarCliente" type="submit" class="btn btn-primary guardar1">Guardar</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
