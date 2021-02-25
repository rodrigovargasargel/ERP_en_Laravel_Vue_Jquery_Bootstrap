<div class="modal fade" role="dialog" id="modal-cierre-ot">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title text-center">Finalizar OT <span class="id_tkt"></span> -> Ticket <span class="id_tkt"></span> </h4>
			</div>
			<div class="modal-body">
			  <div class="row">
				<form method="post" id="form-cierre" enctype="multipart">
					{{ csrf_field() }}
					<div class="col-xs-6 col-sm-4 col-md-4">
						<div class="form-group ">
							<strong> * Fecha LLegada:</strong>
							<input type="date" name="fecha_llegada" id="fecha_llegada" class="form-control" value="">
						</div>
					</div>
					<div class="col-xs-6 col-sm-2 col-md-2">
						<div class="form-group ">
							<strong> * Hora LL.:</strong>
							<input type="time" name="hora_llegada" id="hora_llegada" class="form-control" value="">
						</div>
					</div>
					<div class="col-xs-6 col-sm-4 col-md-4">
						<div class="form-group ">
							<strong> * Fecha Salida:</strong>
							<input type="date" name="fecha_salida" id="fecha_salida" class="form-control" value="">
						</div>
					</div>
					<div class="col-xs-6 col-sm-2 col-md-2">
						<div class="form-group ">
							<strong> * Hora S.:</strong>
							<input type="time" name="hora_salida" id="hora_salida" class="form-control" value="">
						</div>
					</div>
					
					<div class="col-xs-6 col-sm-4 col-md-2">
						<strong> Fase:</strong>
						<div class="form-group ">
							<input type="text" name="fase" id="fase" class="form-control" value="">
						</div>
					</div>
					<div class="col-xs-6 col-sm-4 col-md-2">
						<strong> Neutro:</strong>
						<div class="form-group ">
							<input type="text" name="neutro" id="neutro" class="form-control" value="">
						</div>
					</div>
					<div class="col-xs-6 col-sm-4 col-md-2">
						<strong> Tierra:</strong>
						<div class="form-group ">
							<input type="text" name="tierra" id="tierra" class="form-control" value="">
						</div>
					</div>
					<div class="col-xs-12 col-sm-12 col-md-6">
						<div class="form-group ">
							<strong>* Observaciones:</strong>
							<textarea name="observaciones" id="observaciones" class="form-control" value=""></textarea>
							<input type="hidden" name="ot_id" id="nro_ot" value="">
							<input type="hidden" name="ticket_id" id="id_tkt" value="">
						</div>
					</div>

					<div class="col-xs-12 col-sm-12 col-md-12">
						<h5 class="text-center">* Adjuntar Imágenes:</h5>
						@foreach(App\Models\TicketOtImagen::tipoImagenLista() as $key => $tipo)
							<div class="row">
								<div class="col-xs-12 col-sm-12 col-md-12">
									<div class="form-group ">
										<strong>* {{$tipo}}:</strong><text class="text-success" >(Puede seleccionar varios)</text>
										<div  class="fileinput fileinput-new " data-provides="fileinput">
											<span class="btn btn-default btn-file ">
												<input type="file" id="{{$tipo}}" tipo="{{$key}}" onchange="carga_foto(this)" class="form-control archivitos" name="archivos{{$key}}[]" multiple   >
												<div id="visor{{$key}}"></div>
											</span>
										</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>

					<div class="col-xs-4 col-sm-3 col-md-2 text-center">
						<button class="ladda-button btn btn-primary"  data-style="expand-left" type="button" id="graba-cierre" class="btn btn-primary">Grabar</button>
					</div>
					@if ((@Auth::user()->tipo_usuario == 1)|| (@Auth::user()->tipo_usuario == 0))
						<div class="col-xs-4 col-sm-3 col-md-2 text-center">
							<a class="btn btn-danger btn-sm btn-cerrar hidden" title="CERRAR OT"> CERRAR OT</a>
						</div>
					@endif
				</form>
			  </div>
			</div>
		</div>
	</div>
</div>