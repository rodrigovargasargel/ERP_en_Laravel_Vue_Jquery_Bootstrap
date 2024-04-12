<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE-edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
		<title>OT Nro . {{ @$data->tickets->id }}</title>
		<style type="text/css">
			body {
			    font-family: DejaVu Serif, sans-serif;
			    font-size: 0.6em;
			}
			.borde-top{border-top: 1px solid green;}
			.borde-abajo{border-bottom: 1px solid green;}
			.bord3s{border: 1px solid green;}
			.text-left{text-align: left;}
			.text-right{text-align: right;}
			.text-center{text-align: center;}
			.sin-top{margin-top: -10px;}
		</style>
	</head>
	<body>
		<table width="100%">
			<thead>
				<tr>
					<td width="75%"> 
						<table width="95%">
							<thead>
								<tr>
									<th width="17%"> </th>
									<td width="28%"> &nbsp;</td>
									<th width="15%"> </th>
									<td width="40%"> &nbsp;</td>
								</tr>
								<tr>
									<th class="text-right" > Tarea : </th>
									<td class="borde-abajo" > {{ @$data->tickets->ticket_tipo->nombre }} </td>
									<th class="text-right" > Area : </th>
									<td class="borde-abajo" > {{ @$data->tickets->ticket_area->nombre }} </td>
								</tr>
								<tr>
									<th class="text-right"> Servicio : </th>
									<td class="borde-abajo"> {{ @$data->tickets->servicios->Conexion }}  {{ @$data->tickets->servicios->Codigo }}</td>
									<th class="text-right"> Cliente : </th>
									<td class="borde-abajo"> {{ @$data->tickets->clientes->nombre }} </td>
								</tr>
								<tr>
									<th class="text-right"> Contacto :  </th>
									<td class="borde-abajo"> 
										@if(isset($data->tickets->servicios->Contacto) && ($data->tickets->servicios->Contacto != null) && ($data->tickets->servicios->Contacto != ''))
											{{ @$data->tickets->servicios->Contacto }}
										@else 
											* {{ @$data->tickets->clientes->contacto }}
										@endif </td>
									<th class="text-right"> Dirección : </th>
									<td class="borde-abajo"> 
										@if(isset($data->tickets->servicios->Direccion) && 
										($data->tickets->servicios->Direccion != null) && 
										($data->tickets->servicios->Direccion != ''))
											{{ @$data->tickets->servicios->Direccion }} 
										@else 
											* {{ @$data->tickets->clientes->direccion }}
										@endif
									</td>
								</tr>
								<tr>
									<th class="text-right"> Teléfono : </th>
									<td class="borde-abajo"> 
										@if(isset($data->tickets->servicios->Fono) && 
										($data->tickets->servicios->Fono != null) && 
										($data->tickets->servicios->Fono != ''))
											{{ @$data->tickets->servicios->Fono }} 
										@else 
											* {{ @$data->tickets->clientes->telefono }}
										@endif
									</td>
									<th class="text-right"> Email : </th>
									<td class="borde-abajo"> * {{ @$data->tickets->clientes->correo }} </td>
								</tr>
								<tr>
									<th class="text-right"> Fecha Visita : </th>
									<td class="borde-abajo"> {{ @$data->tickets->fecha_visita }} </td>
									<th class="text-right"> Horario : </th>
									<td class="borde-abajo"> {{ @$data->tickets->ticket_horario->hora_desde != null ? @date("H:i", strtotime(@$data->tickets->ticket_horario->hora_desde)) : " " }} - {{ @$data->tickets->ticket_horario->hora_hasta != null ? @date("H:i", strtotime(@$data->tickets->ticket_horario->hora_hasta)) : " " }} </td>
								</tr>
								<tr>
									<th class="text-right"> Estación : </th>
									<td class="borde-abajo"> {{ @$data->tickets->estacion->nombre }}  </td>
									<th class="text-right"> Técnico: </th>
									<td class="borde-abajo"> {{ @$data->tickets->tecnico->nombre }} </td>
									
								</tr>

								<tr>
									<th class="text-right"> Plan : </th>
									<td class="borde-abajo"> {{ @$data->tickets->servicios->plan_nombre }} </td>
									<th class="text-right">  Señal T. :  </th>
									<th class="text-left" >{{ @$data->tickets->servicios->SenalTeorica }} </th>
								</tr>
								<tr>

									<th class="text-right">  Info  :  </th>
									<th class="text-left" colspan="3" >{{ @$data->descripcion }} </th>
								</tr>
							</thead>
						</table>
					</td>
					<td width="25%"> 
						<table width="100%">
							<thead>
								<tr>
									<th>
									</th>
										<img src="data:image/jpeg;base64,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">
								</tr>
								<tr>
									<th>
										<h2 class="text-center"> Orden de Trabajo N° {{ @$data->tickets->id }}</h2>
									</th>
								</tr>
								<tr>
									<td>
										Estado: {{ @$data->ticket_estado->nombre }}
									</td>
								</tr>
							</thead>
						</table>


					</td>

				</tr>
			</thead>
		</table>

		

		
		
		<hr style="color:green">
		
		<br>
		
		<table class="bord3s sin-top" width="100%">
			<tbody>
				
				<tr>
					<td>
					<h4 class="text-left"> Instrucción Especial: </h4>
					{{ @$data->instruccion_especial }} 
					</td>
				</tr>
				
			</tbody>
		</table>

		@php ($cont = 0)
		<br>

		<h4 class="text-left"> Trabajos a realizar:</h4>

		<table class="bord3s sin-top" width="100%">
			<tbody>
				@foreach($ot_detalle as $fila)
				<tr>
					<td>
						- {{$fila->nombre}}
					</td>
				</tr>
				@php ($cont++)
				@endforeach
			</tbody>
		</table>

		<h4 class="text-left"> Equipos a utilizar:</h4>

		<table class="bord3s sin-top" width="100%">
			<tbody>
				@foreach($ot_equipos as $fila)
				<tr>
					<td>
						-{{ @$fila->cantidad}} {{ @$fila->equipos->codigo_barra}} {{@$fila->equipos->descripcion}}
					</td>
				</tr>
				@php ($cont++)
				@endforeach
			</tbody>
		</table>
		<br> &nbsp;
		<table width="100%">
			<tbody>
				<tr>
					<td width="5%">
						Fase:
					</td>
					<td width="25%" class="borde-abajo">
						{{ @$data->tickets->ticket_cierre->fase }}
					</td>
					<td width="3%">
					</td>
					<td width="5%">
						Neutro:
					</td>
					<td width="25%" class="borde-abajo">
						{{ @$data->tickets->ticket_cierre->neutro }}
					</td>
					<td width="3%">
					</td>
					<td width="5%">
						Tierra:
					</td>
					<td width="29%" class="borde-abajo">
						{{ @$data->tickets->ticket_cierre->tierra }}
					</td>
				</tr>
			</tbody>
		</table>
		<br> &nbsp;
		<table  width="100%">
			<tbody>
				<tr>
					<td width="13%">
						Programado por:
					</td>
					<td width="32%" class="borde-abajo">
						
					</td>
					<td width="10%">
					</td>
					<td width="15%">
						Técnico de Soporte:
					</td>
					<td width="30%" class="borde-abajo">
						
					</td>
				</tr>
			</tbody>
		</table>

		@for ($x = $cont; $x < 15; $x++)
			<br> &nbsp;
		@endfor
		<table width="100%">
			<tbody>
				<tr>
					<td width="10%"></td> 
					<td width="20%" class="text-right"> Nombre Cliente : </td> 
					<td width="20%" class="borde-abajo">  </td>
					<td width="10%"></td> 
					<td width="20%" class="text-right"> Nombre Técnico : </td> 
					<td width="20%" class="borde-abajo"> </td>
				</tr>
				<tr>
					<td width="10%"></td> 
					<td width="20%" class="text-right"> RUN Cliente : </td> 
					<td width="20%" class="borde-abajo"> </td>
					<td width="10%"></td> 
					<td width="20%"> </td> 
					<td width="20%" class=""></td>
				</tr>
				<tr>
					<td width="10%"></td> 
					<td width="20%"> &nbsp;</td> 
					<td width="20%" class=""> </td>
					<td width="10%"></td> 
					<td width="20%"> </td> 
					<td width="20%" class=""></td>
				</tr>
				<tr>
					<td width="10%"></td> 
					<td width="20%"> &nbsp;</td> 
					<td width="20%" class=""> </td>
					<td width="10%"></td> 
					<td width="20%"> </td> 
					<td width="20%" class=""></td>
				</tr>
				<tr>
					<td width="10%"></td> 
					<td width="20%"> </td> 
					<td width="20%" class="borde-top"> Firma Cliente </td>
					<td width="10%"></td> 
					<td width="20%"> </td> 
					<td width="20%" class="borde-top"> Firma Técnico </td>
				</tr>
			</tbody>
		</table>
		<br> &nbsp;
		<br> &nbsp;
		<table width="100%">
			<tbody>
				<tr>
					<td width="25%"> <small> Fecha impresión: {{ date("d-m-Y") }} </small> </td>
					<td width="25%"> <small> - Creación OT: {{ @date("d-m-Y", @strtotime($data->created_at)) }} </small> </td>
					<td width="50%"> <small> - Última modificación: {{ @date("d-m-Y", @strtotime($data->updated_at)) }} </small> </td>

				</tr>
			</tbody>
		</table>



	</body>
</html>