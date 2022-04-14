@extends('layouts.app')
@section('title', 'Listado de Proyectos')
@section('content')
<style type="text/css">.bg-info{background-color:#98bfbf; color:#ffffff;} .dataTabless>thead>tr>th{background-color: #2775c8!important;color:white!important;}</style>
<!-- 23c6c8 -->
<div class="container-fluid">
	<div class="row">
		<div class="col-lg-6">
			<h2 class="text-center">Detalle de la Receta</h2>
            <div class="col-lg-6">
                <p>Nombre: {{$receta->nombre}}</p>
            </div>
            <div class="row">
                @foreach ($receta->detalle as $fila)
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-check form-switch" style="font-size:1.2em;">
                            <input class="form-check-input recetas" type="checkbox" style="text-size-adjust: 2em" id="detalle_{{$fila->id}}" estado="0" value="{{$fila->id}}">
                            <label class="form-check-label" for="detalle_{{$fila->id}}">{{$fila->productos->full_name}}</label>
                        </div>
                    </div>
                @endforeach
            </div>
		</div>
		<div class="col-lg-6">
            <h2 class="text-center">Proveedores a Asignar</h2>
            <table class="table-condensed table-hover">
                @for ($i = 1; $i < 5; $i++)
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="col-xs-6 col-sm-4 col-md-3">
                            <strong>  Proveedor {{$i}}:</strong> 
                        </div>
                        <div class="col-xs-6 col-sm-8 col-md-9">
                            <a href="#" id="link_prov_{{$i}}">ver OC</a>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 div_proveedor" id="div_proveedor_{{$i}}">
                        <div class="col-xs-2 col-sm-1 col-md-1">
                            <input class="form-check-input proveedores" type="checkbox" id="chk_prov_{{$i}}" value="0" attr="{{$i}}">
                        </div>
                        <div class="col-xs-10 col-sm-11 col-md-11">
                            <select name="proveedor" id="opt_prov_{{$i}}" attr="{{$i}}" class="form-control proveedor">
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
                    <hr class="hr-sin-top">
                @endfor
            </table>
		</div>
	</div>
</div>


@endsection

@section('mijava')

<script type="text/javascript">
    let tabla;
    let seleccionado = 0;

    let proyecto = {
        id:0,
        nombre:'',
        latitud:'',
        longitud:'',
        bodega:'',
    }

    function cargar_datos(proyecto){
        $('#nombre').val(proyecto.nombre);
        $('#latitud').val(proyecto.latitud);
        $('#longitud').val(proyecto.longitud);
        $('#bodega').val(proyecto.bodega);
        $('#bodega').trigger('change');
    }

    function limpiar_datos(){
        proyecto = {
            id:0,
            nombre:'',
            latitud:'',
            longitud:'',
            bodega:'',
        }
        this.cargar_datos(proyecto);
    }


    $(document).ready(function(){
        tabla = $('.dataTabless').DataTable({
            pageLength: 20,
            responsive: true,
            serverSide: true,
            processing: true,
            order: [[0, "asc"]],
            ajax:  "{{ url('proyectos_datatable') }}",
            dom: '<"html5buttons"B>lTfgitp',
            buttons: [
                {extend: 'excel', title: 'Proyectos Teledata'},
                {extend: 'pdf', title: 'Proyectos Teledata'},
                {extend: 'print',
                    customize: function (win){
                        $(win.document.body).addClass('white-bg');
                        $(win.document.body).css('font-size', '10px');
                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                    }
                }
            ],

            columns: [
                        { data: 'nombre', name: 'nombre', width: '30% !important' },
                        { data: 'latitud', name: 'latitud', width: '10% !important'},
                        { data: 'longitud', name: 'longitud', width: '10% !important'},
                        { data: 'bodega', name: 'bodega', width: '30% !important'},
                        { data: 'opciones', name: 'opciones', width: '20% !important'},
                        ],
            language: {url: '{{url("/")}}/json/lenguaje_tata_table.json'},
        });

        $('.proveedores').click(function(){
            if (this.checked == true){
                seleccionado = Number(this.getAttribute('attr'));
                $('.proveedores').prop( "checked", false );
                this.checked = true;
                $('.div_proveedor').css( "background-color", "white" );
                $('#div_proveedor_'+seleccionado).css( "background-color", "#e0f2f1" )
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
                }

            }

        });

    });


    function grabar_formulario(){
        let id = Number(proyecto.id);
        let url = `{{ url('/') }}/proyectos`;
        let tipo = "POST";
        let accion = "Creado";
        if (id > 0){
            url=`{{ url('/') }}/proyectos/${id}`;
            tipo = "PUT";
            accion = "Modificado";
        }

        proyecto = {
            _method:tipo,
            _token: "{{ csrf_token() }}",
            nombre:$('#nombre').val(),
            latitud:$('#latitud').val(),
            longitud:$('#longitud').val(),
            bodega:$('#bodega option:selected').val(),
        }
        console.log("proyecto",proyecto);
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: proyecto,
            success: function(response) {
                console.log("response",response.data);
                $('#modalFormulario').modal('hide');
                bootbox.alert("Proyecto "+accion);
                tabla.ajax.reload();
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


    function modalFormulario(id) {
        this.limpiar_datos();

        if (id == 0){
            $('.accion').html("Crear");
        } else {
            $.ajax({
                type: 'GET',
                dataType:'json',
                url:`{{ url('/') }}/proyectos/${id}`,

                success:function(datos){
                    proyecto = {
                        id:datos.data.id,
                        nombre:datos.data.nombre,
                        latitud:datos.data.latitud,
                        longitud:datos.data.longitud,
                        bodega:datos.data.bodega,
                    }
                    cargar_datos(proyecto);
                    $('.title-nro').html(datos.nombre);
                }

            });
            $('.accion').html("Editar");
        }
        $('#modalFormulario').modal('show');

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