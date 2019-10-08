@extends('layouts.app')

@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Teledata ERP</h2>
            <ol class="breadcrumb">
                <li>
                    <a href="">Home</a>
                </li>
                <li>
                    <a>Mantenedores</a>
                </li>
                <li class="active">
                    <strong>Editar Radio Planning</strong>
                </li>
            </ol>
        </div>
        <div class="col-lg-2">

        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">

                    <div class="ibox-title">
                        <h5>Editar Radio Planning <small> </small></h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                                <i class="fa fa-wrench"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-user">
                                <li><a href="#">Config option 1</a>
                                </li>
                                <li><a href="#">Config option 2</a>
                                </li>
                            </ul>
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>


                    <div>
                        @if (count($errors)>0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="ibox-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <form name="frmSite" id="storeEstacion" method="post" action="{{ url('mantenedores/sites_modificar') }}">
                                    {{csrf_field()}}
                                    <div class="col-lg-12">
                                        <div class="form-data">
                                            <label for="">Nombre</label>
                                            <input type="hidden" name="id" value="{{$consulta[0]->id}}">
                                            <input type="text" name="nombre" class="form-control" placeholder="Nombre estación" value="{{$consulta[0]->nombre}}">
                                        </div>
                                        <div class="form-data">
                                            <label for="">Dirección</label>
                                            <input type="text" name="direccion" class="form-control" placeholder="Dirección" value="{{$consulta[0]->direccion}}">
                                        </div>
                                        <div class="form-data">
                                            <label for="">Télefono</label>
                                            <input type="text" name="telefono" class="form-control" placeholder="Télefono" value="{{$consulta[0]->telefono}}">
                                        </div>
                                        <div class="form-data">
                                            <label for="contacto">Contacto estación</label>
                                            <input type="text" name="contacto" class="form-control" placeholder="Contacto" value="{{$consulta[0]->contacto}}">
                                        </div>
                                        <div class="form-data">
                                            <label for="correo">Correo</label>
                                            <input type="text" name="correo" class="form-control" placeholder="Email" value="{{$consulta[0]->correo}}">
                                        </div>
                                        <div class="form-data">
                                            <label for="personal_id">Persona encargada</label>
                                            <select name="personal_id" class="form-control">
                                                <option value="">-Seleccione-</option>
                                                @foreach($responsables as $responsable )
                                                    <option value="{{$responsable->id}}" {{ $consulta[0]->personal_id == $responsable->id ? 'selected' : '' }}>{{$responsable->nombre}}</option>
                                                @endforeach
                                            </select>
                                            <!--<input type="text" name="personal_id" class="form-control" value="{{--$consulta[0]->personal_id--}}">-->
                                        </div>
                                        <div class="form-data">
                                            <label for="dueno_cerro">Dueño cerro</label>
                                            <input type="text" name="dueno_cerro" class="form-control" placeholder="Dueño de cerro" value="{{$consulta[0]->dueno_cerro}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-12" style="padding-top:20px;"></div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Coordenadas latitud</label>
                                            <input type="text" id="latitud_coordenada" name="latitud_coordenada" class="form-control coordenadas insert" placeholder="Ingrese latitud" value="{{$consulta[0]->latitud_coordenada}}">
                                        </div>
                                        <div class="form-group">
                                            <label for="longitud_coordenada">Coordenadas longitud</label>
                                            <input type="text" id="longitud_coordenada" name="longitud_coordenada" class="form-control coordenadas insert" placeholder="Ingrese longitud" value="{{$consulta[0]->longitud_coordenada}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div id="EstacionFormMap" style="height:350px; width:100%;"></div>
                                    </div>

                                    <div class="col-lg-12" style="padding-top:20px;"></div>

                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label class="control-label" for="latitud_coordenada_site">Coordenadas Acceso Site</label>
                                            <input id="latitud_coordenada_site" name="latitud_coordenada_site" type="text" placeholder="Ingrese la latitud" class="form-control input-sm coordenadas insert" data-nombre="Latitud" value="{{$consulta[0]->latitud_coordenada}}">
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label" for="longitud_coordenada_site">&nbsp;</label>
                                            <input id="longitud_coordenada_site" name="longitud_coordenada_site" type="text" placeholder="Ingrese la longitud" class="form-control input-sm coordenadas insert" data-nombre="Longitud" value="{{$consulta[0]->longitud_coordenada}}">
                                        </div>
                                    </div>

                                    <div class="col-lg-8">
                                        <div id="EstacionFormSiteMap" style="height:350px; width:100%;"></div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="control-label" for="datos_proveedor_electrico">Datos Proveedor Eléctrico</label>
                                            <textarea id="datos_proveedor_electrico" name="datos_proveedor_electrico" rows="4" class="form-control" placeholder="Ingrese los datos del proveedor eléctrico" data-nombre="Datos Proveedor Eléctrico" >{{$consulta[0]->datos_proveedor_electrico}}</textarea>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="col-lg-12">
                                        <div class="form-data">
                                            <button class="btn btn-primary pull-left" type="submit" onclick="frmSite.submit();this.disabled=true"><i class="fa fa-save"></i> Guardar</button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('mijava')
    <script>
        document.onkeydown=function(evt){
            var keyCode = evt.keyCode;
            if(keyCode == 13)
            {
                return false;
            }
        }

        // Calculate maximum latitude value on mercator projection
        var maxLat = Math.atan(Math.sinh(Math.PI)) * 180 / Math.PI;
        var center
        var mapOptions
        var map
        var mapCenter

        $(document).ready(function(){
            console.log(' entro en ready')
            google.maps.event.addDomListener(window, 'load', initialize);

            function initialize() {

                center = new google.maps.LatLng(-41.3214705, -73.0138898);
                mapOptions = {
                    zoom: 8,
                    center: center,
                    mapTypeId: google.maps.MapTypeId.satellite
                };

                EstacionFormMap = new google.maps.Map(document.getElementById("EstacionFormMap"), mapOptions);
                EstacionFormSiteMap = new google.maps.Map(document.getElementById("EstacionFormSiteMap"), mapOptions);
//                EstacionFormUpdateMap = new google.maps.Map(document.getElementById("EstacionFormUpdateMap"), mapOptions);
//                EstacionFormUpdateSiteMap = new google.maps.Map(document.getElementById("EstacionFormUpdateSiteMap"), mapOptions);
            }

            function showMap(lat, lng) {

                // Validate user input as numbers
                lat = (!isNumber(lat) ? 0 : lat);
                lng = (!isNumber(lng) ? 0 : lng);

                console.log(lat);
                // Create LatLng object
                mapCenter = new google.maps.LatLng(lat, lng);

                var marker = new google.maps.Marker({
                    position: mapCenter,
                    title: 'Marker title',
                    map: EstacionFormUpdateMap
                });

                marker.setMap(EstacionFormUpdateMap);

                setTimeout(function() {
                    google.maps.event.trigger(EstacionFormUpdateMap, "resize");
                    EstacionFormUpdateMap.setCenter(mapCenter);
                    EstacionFormUpdateMap.setZoom(EstacionFormUpdateMap.getZoom());
                }, 1000)
            }

            function showMapSite(lat, lng) {

                // Validate user input as numbers
                lat = (!isNumber(lat) ? 0 : lat);
                lng = (!isNumber(lng) ? 0 : lng);

                // Create LatLng object
                mapCenter = new google.maps.LatLng(lat, lng);

                var marker = new google.maps.Marker({
                    position: mapCenter,
                    title: 'Marker title',
                    map: EstacionFormUpdateSiteMap
                });

                marker.setMap(EstacionFormUpdateSiteMap);

                setTimeout(function() {
                    google.maps.event.trigger(EstacionFormUpdateSiteMap, "resize");
                    EstacionFormUpdateSiteMap.setCenter(mapCenter);
                    EstacionFormUpdateSiteMap.setZoom(EstacionFormUpdateSiteMap.getZoom());
                }, 1000)
            }

            function isNumber(n) {
                return !isNaN(parseFloat(n)) && isFinite(n);
            }

            function latRange(n) {
                return Math.min(Math.max(parseInt(n), -maxLat), maxLat);
            }

            function lngRange(n) {
                return Math.min(Math.max(parseInt(n), -180), 180);
            }

            function validLatitude(lat){
                return isFinite(lat) && Math.abs(lat) <= 90;
            }

            function validLongitude(lng){
                return isFinite(lng) && Math.abs(lng) <= 180;
            }

            $(".coordenadas").on('blur', function() {
                if($(this).hasClass('insert')){
                    console.log(' dio click en coordenadas ')
                    console.log(' tiene la clase insert....')
                    if($(this).attr('id') == 'latitud_coordenada' || $(this).attr('id') == 'longitud_coordenada'){
                        console.log(' tiene una coordenada en el input con attr')
                        latitud = $('#storeEstacion').find('input[name="latitud_coordenada"]').val();
                        longitud = $('#storeEstacion').find('input[name="longitud_coordenada"]').val();

                        if($(this).attr('id') == 'latitud_coordenada' && latitud){
                            if(latitud){
                                if(!validLatitude(latitud)){
                                    bootbox.alert("Ups! Debe ingresar una latitud valida");
                                    $(this).val('')
                                }
                            }
                        }else if($(this).attr('id') == 'longitud_coordenada' && longitud){
                            if(!validLongitude(longitud)){
                                bootbox.alert("Ups! Debe ingresar una longitud valida");
                                $(this).val('')
                            }
                        }

                        if(latitud && longitud){

                            mapCenter = new google.maps.LatLng(latitud, longitud);

                            // var marker = new google.maps.Marker({
                            //     position: mapCenter,
                            //     title: 'Marker title',
                            //     map: EstacionFormMap
                            // });

                            // marker.setMap(EstacionFormMap);

                            setTimeout(function() {
                                google.maps.event.trigger(EstacionFormMap, "resize");
                                EstacionFormMap.setCenter(mapCenter);
                                EstacionFormMap.setZoom(EstacionFormMap.getZoom());
                            }, 1000)
                        }

                    }else{
                        latitud = $('#storeEstacion').find('input[name="latitud_coordenada_site"]').val();
                        longitud = $('#storeEstacion').find('input[name="longitud_coordenada_site"]').val();

                        if($(this).attr('id') == 'latitud_coordenada_site' && latitud){
                            if(latitud){
                                if(!validLatitude(latitud)){
                                    bootbox.alert("Ups! Debe ingresar una latitud valida");
                                    $(this).val('')
                                }
                            }
                        }else if($(this).attr('id') == 'longitud_coordenada_site' && longitud){
                            if(!validLongitude(longitud)){
                                bootbox.alert("Ups! Debe ingresar una longitud valida");
                                $(this).val('')
                            }
                        }

                        if(latitud && longitud){

                            mapCenter = new google.maps.LatLng(latitud, longitud);

                            // var marker = new google.maps.Marker({
                            //     position: mapCenter,
                            //     title: 'Marker title',
                            //     map: EstacionFormSiteMap
                            // });

                            // marker.setMap(EstacionFormMap);

                            setTimeout(function() {
                                google.maps.event.trigger(EstacionFormSiteMap, "resize");
                                EstacionFormSiteMap.setCenter(mapCenter);
                                EstacionFormSiteMap.setZoom(EstacionFormSiteMap.getZoom());
                            }, 1000)
                        }
                    }
                }else{
                    if($(this).attr('id') == 'latitud_coordenada' || $(this).attr('id') == 'longitud_coordenada'){

                        latitud = $('#updateEstacion').find('input[name="latitud_coordenada"]').val();
                        longitud = $('#updateEstacion').find('input[name="longitud_coordenada"]').val();

                        if($(this).attr('id') == 'latitud_coordenada' && latitud){
                            if(!validLatitude(latitud)){
                                bootbox.alert("Ups! Debe ingresar una latitud valida");
                                $(this).val('')
                            }
                        }else if($(this).attr('id') == 'longitud_coordenada' && longitud){
                            if(!validLongitude(longitud)){
                                bootbox.alert("Ups! Debe ingresar una longitud valida");
                                $(this).val('')
                            }
                        }

                        if(latitud && longitud){

                            mapCenter = new google.maps.LatLng(latitud, longitud);

                            var marker = new google.maps.Marker({
                                position: mapCenter,
                                title: 'Marker title',
                                map: EstacionFormUpdateMap
                            });

                            marker.setMap(EstacionFormUpdateMap);

                            setTimeout(function() {
                                google.maps.event.trigger(EstacionFormUpdateMap, "resize");
                                EstacionFormUpdateMap.setCenter(mapCenter);
                                EstacionFormUpdateMap.setZoom(EstacionFormUpdateMap.getZoom());
                            }, 1000)
                        }

                    }else{
                        latitud = $('#updateEstacion').find('input[name="latitud_coordenada_site"]').val();
                        longitud = $('#updateEstacion').find('input[name="longitud_coordenada_site"]').val();

                        if($(this).attr('id') == 'latitud_coordenada_site' && latitud){
                            if(latitud){
                                if(!validLatitude(latitud)){
                                    bootbox.alert("Ups! Debe ingresar una latitud valida");
                                    $(this).val('')
                                }
                            }
                        }else if($(this).attr('id') == 'longitud_coordenada_site' && longitud){
                            if(!validLongitude(longitud)){
                                bootbox.alert("Ups! Debe ingresar una longitud valida");
                                $(this).val('')
                            }
                        }

                        if(latitud && longitud){

                            mapCenter = new google.maps.LatLng(latitud, longitud);

                            // var marker = new google.maps.Marker({
                            //     position: mapCenter,
                            //     title: 'Marker title',
                            //     map: EstacionFormUpdateSiteMap
                            // });

                            // marker.setMap(EstacionFormMap);

                            setTimeout(function() {
                                google.maps.event.trigger(EstacionFormUpdateSiteMap, "resize");
                                EstacionFormUpdateSiteMap.setCenter(mapCenter);
                                EstacionFormUpdateSiteMap.setZoom(EstacionFormUpdateSiteMap.getZoom());
                            }, 1000)
                        }
                    }
                }
            })
        });
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD7_zeAQWpASmr8DYdsCq1PsLxLr5Ig0_8" type="text/javascript"></script>
@endsection
