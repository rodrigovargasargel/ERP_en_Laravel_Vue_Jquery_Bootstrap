@extends('layouts.app')
@section('title', 'Clientes')
@section('content')

	<div class="modal fade" role="dialog" id="modalContactos">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title modal-title-accion">Agregar Contacto</h4>
					<h4><span class="modal-title-contacto"></span></h4>
				</div>
				<div class="modal-body">
					<div class="row">
						<form id="insertContactos" class="insertContactos">
							<div class="col-md-6 form-group">
								<label>Nombre Contacto</label>
								<input id="NombreContacto" name="NombreContacto" class="form-control" validate="not_null">
							</div>
							<div class="col-md-6 form-group">
								<label>Tipo de Contacto</label>
								<select class="form-control" name="TipoContacto" id="TipoContacto"  data-live-search="true" data-container="body">
								</select>
							</div>

							<div class="col-md-6 form-group">
								<label>Correo</label>
								<input name="CorreoContacto" class="form-control" validate="email">
							</div>
							<div class="col-md-6 form-group">
								<label>Teléfono</label>
								<input name="TelefonoContacto" class="form-control">
								<input type="hidden" id="IdClienteOculto" name="IdClienteOculto" class="form-control">
								<input type="hidden" id="IdContactoOculto" name="IdContactoOculto" class="form-control">
							</div>
						</form>

						<div class="col-md-12">
							<br>
							<button id ="guardarContacto" type="button" class="btn btn-primary guardarContacto">Guardar</button>
						</div>
					</div>
					<hr>
					<div class="panel">
						<!-- Panel body -->
						<div class="panel-body">
							<div class="dataContactos">
								<h4>No hay información</h4>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
		<div class="modal fade" role="dialog" id="agregarGiro">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">Agregar Giro</h4>
					</div>
					<div class="modal-body">
						<form id="insertGiro">
							<div class="row">
								<div class="col-md-12 form-group">
								<label>Giro</label>
									<input name="nombreGiro" class="form-control" validate="not_null">
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-purple" id="guardarGiro">Guardar</button>
					</div>
				</div>
			</div>
		</div>
		<div id="container" class="">

			<div class="boxed">
				<div id="content-container">
					<div id="page-title" style="padding-right: 25px;">
					</div>
					<br>
					<ol class="breadcrumb">
						<li><a href="#">Inicio</a></li>
						<li class="active">Clientes</li>
					</ol>
					<div id="page-content">
						<div class="row">
							<div class="col-md-12">
								<div class="panel ">
									<!--Panel heading-->
									<div class="panel-heading">
										<h3 class="panel-title">Modulo Cliente</h3>
									</div>
									<!--Panel body-->
									<div class="panel-body">
										<!--Tabs content-->
										<div class="tab-content">
											<div id="tabs-box-1" class="tab-pane fade in active form-cont1">
												<div class="row">
													<div class="col-md-12">
														<h3>Crear Nuevo Cliente</h3><br>
													</div>
												</div>
												<form id="insertCliente">
													<div class="row">
														<div class="col-md-3 form-group">
															<label>Tipo de Cliente</label>
															<select name="TipoCliente" class="form-control TipoCliente" data-live-search="true" validate="not_null">
															</select>
														</div>
														<div class="col-md-3 form-group">
															<label>Tipo de Pago</label>
															<select name="TipoPago" id="TipoPago" class="form-control TipoPago" data-live-search="true" validate="not_null">

															</select>
														</div>
														<div class="col-md-2 form-group">
															<div class="checkbox" style="margin: 18px auto">
																<input id="PoseePac" name="PoseePac" class="magic-checkbox" type="checkbox">
																<label for="PoseePac">Posee PAC</label>

																<input id="PoseePrefactura" name="PoseePrefactura" class="magic-checkbox" type="checkbox">
																<label for="PoseePrefactura">Posee Prefactura</label>
															</div>
														</div>
														<div class="col-md-3 form-group">
															<label>Rut</label>
															<input name="Rut" class="form-control" validate="not_null">
														</div>
														<div class="col-md-1 form-group">
															<label>Dv</label>
															<input id="Dv" name="Dv" class="form-control" validate="not_null" disabled>
														</div>
													</div>
													<div class="row">
														<div class="col-md-4 form-group">
															<label>Clase Cliente</label>
															<select name="ClaseCliente" class="form-control ClaseCliente" data-live-search="true" validate="not_null">
															</select>
														</div>
														<div class="col-md-4 form-group">
															<label> Razón social / Cliente</label>
															<input name="Nombre" class="form-control" validate="not_null">
														</div>
														<div class="col-md-4 form-group">
															<label>Alias</label>
															<input name="Alias" class="form-control">
														</div>
													</div>
													<div class="row">
														<div class="col-md-12 form-group">
															<label>Dirección Comercial</label>
															<textarea name="DireccionComercial" class="form-control" validate="not_null"></textarea>
														</div>
													</div>
													<div class="row">
														<div class="col-md-4 form-group">
															<label>Giro</label>
															<div class="input-group">
																<select id="Giro" name="Giro" class="form-control " data-live-search="true" validate="not_null">
																</select>
																<span class="input-group-btn">
																	<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#agregarGiro"><i class="fa fa-plus" aria-hidden="true"></i></button>
																</span>
															</div>
														</div>
														<div class="col-md-4 form-group">
															<label>Region</label>
															<select id="Region" name="Region" class="form-control" >
															</select>
														</div>
														<div class="col-md-4 form-group">
															<label>Ciudad</label>
															<select id="Ciudad" name="Ciudad" class="form-control" data-live-search="true" validate="not_null">
															</select>
														</div>
													</div>
													<div class="row">
														<div class="col-md-4 form-group">
															<label>Contacto</label>
															<div class="input-group">
																<input name="Contacto" class="form-control">
																<span class="input-group-btn">
																	<button id="agregarContactos" type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalContactos"><i class="fa fa-plus" aria-hidden="true"></i></button>
																</span>
															</div>
														</div>
														<div class="col-md-4 form-group">
															<label>Teléfono</label>
															<input name="Telefono" class="form-control">
														</div>
														<div class="col-md-4 form-group">
															<label>Correo</label>
															<input name="Correo" class="form-control" validate="email">
														</div>
													</div>
													<div class="row">
														<div class="col-md-12 form-group">
															<label>Notas</label>
															<textarea name="Comentario" class="form-control"></textarea>
														</div>
													</div>
												</form>
												<div class="row">
													<div class="col-md-12">
														<br>
														<button id ="guardarCliente" type="button" class="btn btn-primary guardarCliente">Guardar</button>
														<button id ="guardarClienteIrServicio" type="button" class="btn btn-primary guardarCliente">Guardar y Crear Servicio</button>
													</div>
												</div>
											</div>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
@endsection

@section('mijava')
	<script src="{!! asset('js/methods_global/methods.js') !!}"></script>
	<script src="{!! asset('js/methods_global/mapa.js') !!}"></script>
	<script src="{!! asset('js/methods_global/mapaEdit.js') !!}"></script>
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD7_zeAQWpASmr8DYdsCq1PsLxLr5Ig0_8" type="text/javascript"></script>
	<script src="{!! asset('js/clientes/controller.js') !!}"></script>
@endsection