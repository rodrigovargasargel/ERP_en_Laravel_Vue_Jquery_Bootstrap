<div class="row container-form-datosTecnicos callout callout-success" attr="insertMensualidadPuertosPublicos.php">
	<div class="col-md-12">
		<h3>Mensualidad de Puerto Públicos</h3>
	</div>
	<div class="col-md-12 form-group" rows="5">
		<label>Puerto TCP/UDP</label>
		<input name="puerto" class="form-control" value="{{old('puerto')}}">
		<input name="id_servicio" type="hidden" value="{{old('id_servicio')}}">
	</div>
	<div class="col-md-12 form-group" rows="5">
		<label>Descripción</label>
		<textarea name="descripcion" class="form-control"> {{old('ip')}}</textarea>
	</div>
</div>