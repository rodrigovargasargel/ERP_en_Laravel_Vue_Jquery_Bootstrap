<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE-edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
		<title>Rendicion Nro . {{ @$data->id }}</title>
		<style type="text/css">
			body {
			    font-family: DejaVu Serif, sans-serif;
			    font-size: 0.6em;
			}
			.bordes2lt{border-top: 1px solid green;border-left: 1px solid green;}
			.bordes2lb{border-bottom: 1px solid green;border-left: 1px solid green;}
			.bordes3t{border-top: 1px solid green;border-left: 1px solid green;border-right: 1px solid green;}
			.bordes3l{border-bottom: 1px solid green;border-top: 1px solid green;border-left: 1px solid green;}
			.bordes3b{border-bottom: 1px solid green;border-right: 1px solid green;border-left: 1px solid green;}
			.bordes4{border: 1px solid green;}
			.bordest{border-top: 1px solid green;}
			.text-left{text-align: left;}
			.text-right{text-align: right;}
			.text-center{text-align: center;}
			.sin-top{margin-top: -10px;}
            .font16{font-size: 1.1rem; font-weight: 600;}
            .font14{font-size: 0.9rem; font-weight: 600;}
            .bord3s {background-color: #f5f5f5;}
		</style>
	</head>
	<body>
        <table width="100%">
			<tr>
				<td rowspan="2" colspan="2" width="20%"> 
					<img src="data:image/jpeg;base64,/9j/4QAYRXhpZgAASUkqAAgAAAAAAAAAAAAAAP/sABFEdWNreQABAAQAAAA8AAD/4QMpaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wLwA8P3hwYWNrZXQgYmVnaW49Iu+7vyIgaWQ9Ilc1TTBNcENlaGlIenJlU3pOVGN6a2M5ZCI/PiA8eDp4bXBtZXRhIHhtbG5zOng9ImFkb2JlOm5zOm1ldGEvIiB4OnhtcHRrPSJBZG9iZSBYTVAgQ29yZSA1LjUtYzAxNCA3OS4xNTE0ODEsIDIwMTMvMDMvMTMtMTI6MDk6MTUgICAgICAgICI+IDxyZGY6UkRGIHhtbG5zOnJkZj0iaHR0cDovL3d3dy53My5vcmcvMTk5OS8wMi8yMi1yZGYtc3ludGF4LW5zIyI+IDxyZGY6RGVzY3JpcHRpb24gcmRmOmFib3V0PSIiIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIiB4bWxuczpzdFJlZj0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL3NUeXBlL1Jlc291cmNlUmVmIyIgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIiB4bXBNTTpEb2N1bWVudElEPSJ4bXAuZGlkOjg4RTBCQzlBOTE3NjExRTZBNzg2RjgwMzZBQzg4MDM1IiB4bXBNTTpJbnN0YW5jZUlEPSJ4bXAuaWlkOjg4RTBCQzk5OTE3NjExRTZBNzg2RjgwMzZBQzg4MDM1IiB4bXA6Q3JlYXRvclRvb2w9IkFkb2JlIFBob3Rvc2hvcCBDUzUgV2luZG93cyI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkRENUM0MDkzMUY0MzExRTFBNzA2OEMyMEJFQkE0NDAzIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOkRENUM0MDk0MUY0MzExRTFBNzA2OEMyMEJFQkE0NDAzIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+/+4ADkFkb2JlAGTAAAAAAf/bAIQABgQEBAUEBgUFBgkGBQYJCwgGBggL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">
				</td>
                <td width="60%" class="text-center font16" >
                    RENDICION DE FONDOS Y REEMBOLSO DE GASTOS
                </td>
                <td width="20%" class="text-center font16" >
                     {{ $data->id }}
                </td>
            </tr>
            <tr>
                <td class="text-center font14" >
                    SISTEMA ERP TELEDATA
                </td>
                <td class="text-center" >
                    N° RENDICIÓN
                </td>
            </tr>
        </table>

        <table width="95%">
            <thead>
                <tr>
                    <th width="17%"> </th>
                    <td width="28%"> &nbsp;</td>
                    <th width="15%"> </th>
                    <td width="40%"> &nbsp;</td>
                </tr>
                <tr>
                    <th class="text-right" > Solicitante : </th>
                    <td class="borde-abajo" > {{ @$data->usuarios->nombre }} </td>
                    <th class="text-right" > Rut : </th>
                    <td class="borde-abajo" > {{ @$data->usuarios->rut}} </td>
                </tr>
                <tr>
                    <th class="text-right" > Cargo : </th>
                    <td class="borde-abajo" > {{ @$data->usuarios->cargo }} </td>
                    <th class="text-right" > Fecha Rendición : </th>
                    <td class="borde-abajo" > {{ @$data->fecha_rendicion}} </td>
                </tr>
                <tr>
                    <th class="text-right" > Cta Vista/Cte : </th>
                    <td class="borde-abajo" > {{ @$data->usuarios->cuenta_cte }} </td>
                    <th class="text-right" > Banco : </th>
                    <td class="borde-abajo" > {{ @$data->usuarios->banco}} </td>
                </tr>
                <tr>
                    <th colspan="4">&nbsp;</th>
                </tr>
            </thead>
        </table>


		@php ($boletas = 0)
		@php ($facturas = 0)
		@php ($otros = 0)
		@php ($cont = 0)
		@if (($data->vobo1 !== null) || ($data->estado == 2))
			<table class="sin-top" width="100%">
				<tbody>
					<thead>
						<tr class="bord3s">
							<th width="7%" class="bordes3l">Fecha</th>
							<th width="7%" class="bordes3l">T Doc.</th>
							<th width="8%" class="bordes3l">Folio</th>
							<th width="20%" class="bordes3l">Observaciones</th>
							<th width="10%" class="bordes3l">Detalle</th>
							<th width="7%" class="bordes3l">N° OT</th>
							<th width="20%" class="bordes3l">Proyecto</th>
							<th width="7%" class="bordes3l">Otros</th>
							<th width="7%" class="bordes3l">Boleta</th>
							<th width="7%" class="bordes4">Factura</th>
						</tr>
					</thead>
				</tbody>
				<thead>
					@foreach($detalle as $fila)
						<tr>
							<td class="bordes2lt">
								{{ @date("d-m-Y", strtotime($fila->fecha)) }}
							</td>
							<td class="bordes2lt text-center">
								{{ @$fila->tipo_comprob }} 
							</td>
							<td class="bordes2lt text-right">
								{{ @$fila->comprobante}} 
							</td>
							<td class="bordes2lt">
								{{ @$fila->descripcion}} 
							</td>
                            <td class="bordes2lt">
								{{ @$fila->rendicion_tipos->tipo}} 
							</td>
                            <td class="bordes2lt">
                                @php ($x = 0)
                                @foreach ($ots as $item)
                                    @if(@$fila->id == $item->rendicion_detalles_id)
                                        @if($x == 1)
                                            , 
                                        @endif
                                        {{ $item->ticket_ot_id }}
                                        @php ($x = 1)
                                    @endif
                                @endforeach
							</td>
                            <td class="bordes2lt">
								{{ @$fila->proyectos->nombre }} 
							</td>
							<td class="bordes2lt text-right">
                                @if((@$fila->tipo_comprob != "boleta") && (@$fila->tipo_comprob != "factura"))
								    {{ number_format(@$fila->valor ,0,',','.') }}
                                    @php ($otros += @$fila->valor)
                                @endif
							</td>
                            <td class="bordes2lt text-right">
                                @if(@$fila->tipo_comprob == "boleta")
								    {{ number_format(@$fila->valor ,0,',','.') }}
                                    @php ($boletas += @$fila->valor)
                                @endif
							</td>
                            <td class="bordes3t text-right">
								@if(@$fila->tipo_comprob == "factura")
								    {{ number_format(@$fila->valor ,0,',','.') }}
                                    @php ($facturas += @$fila->valor)
                                @endif 
							</td>
						</tr>
						@php ($cont++)
						
					@endforeach

                    <tr>
                        <td colspan="10" class="bordest"> &nbsp; </td>
                    </tr>
                    @php ($total = $otros + $boletas + $facturas)
					<tr><td colspan="7"></td><td class="text-right bordes2lt"> {{ number_format($otros,0,',','.') }} </td>
                        <td class="text-right bordes2lt"> {{ number_format($boletas,0,',','.') }} </td>
                        <td class="text-right bordes3t"> {{ number_format($facturas,0,',','.') }} </td>
                    </tr>
                    <tr>
                        <td colspan="7"> &nbsp; </td><td colspan="2" class="text-right bord3s bordes3l"> <b>TOTAL : </b> </td>
                        <td class="text-right bordes4"> {{ number_format($total,0,',','.') }} </td>
                    </tr>
                    <tr>
                        <td colspan="10"> &nbsp; </td>
                    </tr>
					<tr><td></td><td colspan="8" class="text-center">RESUMEN:</td><td></td></tr>
					<tr><td></td><td colspan="2" class="bordes3l bord3s text-center"> N° RENDICION</td>
                        <td class="bordes3l bord3s text-center"> MONTO ENTREGADO</td>
                        <td colspan="2" class="bordes3l bord3s text-center"> MONTO RENDIDO</td>
                        <td class="bordes3l bord3s text-center"> SALDOS</td>
                        <td colspan="2" class="bordes4 bord3s">FECHA DE PAGO/CIERRE</td>
                        <td></td>
                    </tr>
					<tr><td></td><td colspan="2" class="bordes2lb text-center">{{$data->id}}</td>
                        <td class="bordes2lb text-right"> {{ number_format(($data->monto_recibido),0,',','.') }} </td> 
                        <td colspan="2" class="bordes2lb text-right"> {{ number_format(($total),0,',','.') }} </td>
                        <td class="bordes2lb text-right"> {{ number_format(($data->monto_recibido - $total),0,',','.') }} </td>
                        <td colspan="2" class="bordes3b text-center"> {{ @date("d-m-Y", strtotime($data->fecha_pago)) }} </td>
                        <td></td>
                    </tr>
				</thead>
			</table>
		@else
			<h2> R  E  N  D  C  I  Ó  N  &nbsp;  A Ú N   &nbsp;  N O  &nbsp;  H A  &nbsp;  S I D O  &nbsp;  E N V I A D A  </h2>
		@endif
		

		<br> &nbsp;
		<br> &nbsp;
		<table width="100%">
			<tbody>
                <tr>
					<td width="20%"> Solicitante: {{ @$data->usuarios->nombre }} </td>
					<td width="30%"> Visto Bueno 1: {{ @$data->usuario_aprueba1->nombre }} </td>
					<td width="30%"> Vo Bo Finanzas: {{ @$data->usuario_aprueba2->nombre}} </td>
				</tr>
                <tr>
                    <td colspan="3"> &nbsp; </td>
                </tr>
				<tr>
					<td width="20%"> <small> Fecha impresión: {{ date("d-m-Y") }} </small> </td>
					<td width="30%"> <small> - Creación Rendición: {{ @date("d-m-Y", @strtotime($data->created_at)) }} </small> </td>
					<td width="30%"> <small> - Última modificación: {{ @date("d-m-Y", @strtotime($data->updated_at)) }} </small> </td>
				</tr>
			</tbody>
		</table>

	</body>
</html>