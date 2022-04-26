@extends('layouts.app')
@section('title', 'Listado de Proyectos')
@section('content')
<style type="text/css">.subtitle{ color:#2775c8; margin-bottom: 20px;} .titulos{color:#2775c8!important; text-decoration: underline; margin-bottom: 20px;}</style>
<!-- 23c6c8 -->
<div class="container-fluid">
	<div class="row">
        <div class="col-xs-7 col-sm-8 col-md-9">
            <h2 class="text-center">Generar Órdenes de Compra desde una Receta</h2> 
        </div>

        <div class="col-xs-3 col-sm-3 col-md-2">
            <div class="form-group" id="genera_oc">
                <p class="control-label" for="button">&nbsp;</p>
                <button class="btn btn-primary pull-right" type="button" onclick="generar_ocs()"><i class="fa fa-plus"></i> Generar Ordenes de Compra</button>
            </div>
        </div>

        <div class="col-xs-2 col-sm-1 col-md-1">
            <p class="control-label" for="button">&nbsp;</p>
            <a class="btn btn-primary" href="{{ route('recetas.index') }}"> Volver</a>
        </div>
    </div>
    <hr>

    <div>
        <div class="alert alert-info" role="alert">
            Paso 1: Seleccione Proveedor y haga click en el check ( <input class="form-check-input" type="checkbox"> ) ... Paso 2: Haga clic en los checks de los equipos que comprará a ese proveedor ... los equipos se asocian al proveedor que esté checkeado ... finalmente hacer click en el botón de generar Orden de Compra
        </div>
		<div class="col-lg-6">
			<h3 class="text-center titulos">Detalle de la Receta</h3>
            <div class="col-lg-6">
                <h4 class="subtitle">Nombre: {{$receta->nombre}}</h4>
            </div>
            <div class="row" id="div_recetas">
                @foreach ($receta->detalle as $fila)
                    <div class="col-xs-12 col-sm-12 col-md-12" data-prov="0">
                        <div class="form-check" style="font-size:1em; margin-bottom: 10px;">
                            <input class="form-check-input recetas" type="checkbox" style="text-size-adjust: 2em" id="detalle_{{$fila->id}}" equipo="{{$fila->id}}" value="0">
                            <label class="form-check-label" for="detalle_{{$fila->id}}">{{$fila->cantidad}} - {{$fila->productos->full_name}}</label>
                        </div>
                    </div>
                @endforeach
            </div>

		</div>
		<div class="col-lg-6">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <select name="proyectos" id="opt_proyectos" class="form-control proyectos">
                    <option value=""> --- Seleccione Proyecto (Opcional) --- </option>
                    @foreach($proyectos as $fila )
                        <option value="{{$fila->id}}"> {{@$fila->nombre}} </option>
                    @endforeach
                </select>
            </div>

            <h3 class="text-center titulos">Proveedores a Asignar</h3>
            <div id="lista-proveedores">
                @for ($i = 1; $i < 5; $i++)
                    <div class="col-xs-12 col-sm-12 col-md-12" style="margin-bottom: 10px;">
                        <div class="col-xs-6 col-sm-4 col-md-3">
                            <strong>  Proveedor {{$i}}:</strong> 
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 div_proveedor" id="div_proveedor_{{$i}}">
                        <div class="col-xs-2 col-sm-1 col-md-1">
                            <input class="form-check-input proveedores" type="checkbox" id="chk_prov_{{$i}}" value="0" attr="{{$i}}">
                        </div>
                        <div class="col-xs-10 col-sm-11 col-md-11">
                            <select name="proveedor" id="opt_prov_{{$i}}" class="form-control proveedor">
                                <option value=""> --- Seleccione Proveedor --- </option>
                                @foreach($proveedores as $fila )
                                    <option value="{{$fila->id}}" > 
                                        {{ @$fila->rut }}-{{ @$fila->dv }} | {{@$fila->nombre}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12" id="div_lista_{{$i}}" style="min-height: 100px">
                            <p> * Acá se irán agregando los equipos seleccionados</p>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <hr>
                    </div>
                @endfor
            </div>
		</div>
	</div>
</div>


@endsection

@section('mijava')

<script type="text/javascript">
    let seleccionado = 0;

    $(document).ready(function(){
        seleccionado = 0;  //para que al recargar no se mantenga la variable seteda
        checkboxes=document.getElementsByTagName('input'); //recorrer los checkbox para desmarcarlos
		for(i=0;i<checkboxes.length;i++){
			if(checkboxes[i].type == "checkbox"){
				checkboxes[i].checked=false;
			}
		}

        $('.proveedores').click(function(){
            if (this.checked == true){
                seleccionado = Number(this.getAttribute('attr'));
                $('.proveedores').prop( "checked", false );
                $('.div_proveedor').css( "background-color", "white" );
                $('#div_proveedor_'+seleccionado).css( "background-color", "#e0f2f1" );
                this.checked = true;
            } else {
                seleccionado = 0;
            }
        });

        $('.recetas').click(function(){
            if (this.checked == true){
                if(Number(seleccionado) > 0 ){
                    this.parentNode.fontSize = "10px";
                    let my_div = this.parentNode.parentNode;
                    document.getElementById('div_lista_'+seleccionado).appendChild(my_div);
                    my_div.dataset.prov = seleccionado;
                } else {
                    this.checked=false;
                    swal('No se detecta proveedor seleccionado ... ',"Debe seleccionar y marcar un proveedor para luego asignarle equipos",'error');
                }
            } else {
                let my_div = this.parentNode.parentNode;
                let fila_proveedor = my_div.dataset.prov;
                if (Number(fila_proveedor) > 0) {
                    document.getElementById('div_lista_'+fila_proveedor).removeChild(my_div);
                    document.getElementById('div_recetas').appendChild(my_div);
                    my_div.dataset.prov = 0;
                }
            }
        });

    });

    function generar_ocs(){
        let hay_equipos = false; let chk_prov = false;
        let proveedores = []; 
        let equipos = [];
        let id_equipo = 0;
        for (let x = 1; x < 5; x++){
            chk_prov = false; equipos = [];
            proveedor = $('#opt_prov_'+x).val();
            proveedor_txt = $(`#opt_prov_${x} option:selected`).text();
            $('#div_lista_'+x).find('input').each(function() {
                id_equipo = $(this).attr('equipo');
                chk_prov = true;
                hay_equipos = true;
                equipos.push({"equipo":id_equipo});
            })
            if (chk_prov && ((proveedor == null) || (proveedor == ''))) {
                swal('error',"Hay equipos sin proveedor seleccionado",'error');
                return false;
            }
            if (chk_prov && (equipos.length > 0 )) {
                proveedores.push({"proveedor":proveedor, "equipos":equipos});
            }
        }
        if (!hay_equipos && (proveedores.length < 1)) {
            swal('No se han detectado equipos asociados a proveedores',"Debe ir seleccionando y marcando proveedores y checkando equipos para asignarlos al proveedor seleccionado",'error');
            return false;
        }
        console.log("listita", proveedores);
        grabar_formulario(proveedores);
    }

    function grabar_formulario(listado){
        let url = `{{ url('/') }}/receta/grabar_oc_receta`;
        let url_oc = `{{ url('/ocs') }}/`;
        data = {
            _token: "{{ csrf_token() }}",
            listado:listado,
            proyecto:$('#opt_proyectos').val();,
        }
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: data,
            success: function(response) {
                console.log("response",response);
                //habilito los links para ver las OCs generadas
                let html = ''; 
                let lista = '';
                let cant = 0;
                response.data.forEach(fila => {
                    html += `<h4><a target="_blank" class="btn-sm fa fa-edit" href="${url_oc}${fila.oc}/edit"> -> ${fila.rut}  ${fila.proveedor} | Nro OC: ${fila.oc} </a></h4>`;
                    lista += fila.oc + ", ";
                    cant++;
                });

                $('#lista-proveedores').html(html);
                $('#genera_oc').html(cant + ' Órdenes generadas ->');
                swal('Ordenes de Compra Creadas',`Nros: ${lista} puede editarlas haciendo clic en el listado que se ha generado`,'info');
            },
            error:function (jqXHR, exception) {
                console.log(jqXHR);
                obj = jqXHR.responseJSON.errors;
                Object.keys(obj).forEach(function(key) {
                    errores += obj[key];
                });
                bootbox.alert('Ha ocurrido un error '+ errores );
            }
        });

    }


   
</script>
@stop
<style scoped>
    input[type=checkbox] {
        -ms-transform: scale(1.5); /* IE */
        -moz-transform: scale(1.5); /* FF */
        -webkit-transform: scale(1.5); /* Safari y Chrome */
        -o-transform: scale(1.5); /* Opera */
        padding: 5px;
        margin: 5px !important;
    }
    .text-success{
        font-size: 1.2em;
    }
</style>