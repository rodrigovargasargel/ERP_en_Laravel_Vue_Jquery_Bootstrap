<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
*/

Auth::routes();

Route::group(['middleware' => ['auth']], function () {


        Route::get('/', function () {
            return view('home');
        });

       /*Route::post('/register', );
        });*/

    Route::get('/','HomeController@index' )->name('home');

        // RUTAS PARA CLIENTES, SERVICIOS y OTS

        Route::resources([
            'clientes'      => 'ClienteController',
            'giros'         => 'GiroController',
            'contactos'     => 'ContactoController',
            'servicios'     => 'ServicioController',
            'planes'        => 'PlanController',
            'correos'       => 'MotivoCorreoController',
            'ots'           => 'TicketOtController',
            'solicitudes'   => 'OcSolicitudController',
            'ocs'           => 'OrdenesCompraController',
            'guias'         => 'GuiasDespachoController',
            'documentos_sii'=> 'DocumentoSiiController',
            'rendiciones'   => 'RendicionController',

        ]);

        // RUTAS OCs y SOLICITUDES
        Route::get('/solicitudes/productos/{id}', 'OcSolicitudController@productos')->name('solicitudes.productos');
        Route::get('/solicitudes/comentarios/{id}', 'OcSolicitudController@comentarios')->name('solicitudes.comentarios');
        Route::get('/solicitudes/ordenes/{id}', 'OcSolicitudController@ordenes')->name('solicitudes.ordenes');
        Route::post('/solicitudes/filtro', 'OcSolicitudController@lista_filtro');
        Route::post('/ocs/filtro', 'OrdenesCompraController@lista_filtro');
        Route::get('/ocs/productos/{id}', 'OrdenesCompraController@productos')->name('ocs.productos');
        Route::get('/ocs/comentarios/{id}', 'OrdenesCompraController@comentarios')->name('ocs.comentarios');
        Route::get('/ocs/solicitud/{id}', 'OrdenesCompraController@solicitud')->name('ocs.solicitud');
        Route::get('/ocs/sending/{oc}', 'OrdenesCompraController@sending')->name('ocs.sending');
        Route::get('/ocs/pagado/{id}/{pagado}', 'OrdenesCompraController@pagado')->name('ocs.pagado');
        Route::post('/oc/grabar/{id}', 'OrdenesCompraController@grabar_fila')->name('oc.grabar_fila');
        Route::post('/oc/grabar_descuento/{id}', 'OrdenesCompraController@grabar_descuento')->name('oc.grabar_descuento');
        Route::post('/oc/eliminar_fila', 'OrdenesCompraController@destroy_detail')->name('oc.eliminar_fila');
        Route::get('/ocs_datatable/{estado?}', 'OrdenesCompraController@datatable')->name('oc.datatable');

        Route::get('servicios/create/{factibilidad?}','ServicioController@create')->name('servicios.createf');

        //  RUTAS GUIAS  
        Route::get('/guia/send_guia_bsale/{id}/{tipo?}', 'GuiasDespachoController@send_guia_bsale')->name('guia.send_guia_bsale');
        Route::get('/guia/get_guias_bsale', 'GuiasDespachoController@get_guias_bsale')->name('guia.get_guias_bsale');
        Route::get('/guia/get_guia_detalle_bsale/{id}', 'GuiasDespachoController@get_guia_detalle_bsale')->name('guia.get_guia_detalle_bsale');
        Route::get('/guia/get_guia_pdf_bsale/{id}/{tipo}', 'GuiasDespachoController@get_guia_pdf_bsale')->name('guia.get_guia_pdf_bsale');
        Route::get('/guia/dataGuias/{estado?}', 'GuiasDespachoController@dataGuias')->name('guia.dataGuias');
        Route::get('/guia/detalle/{id}', 'GuiasDespachoController@detalle')->name('guia.detalle');
        Route::post('/guia/store_detalle', 'GuiasDespachoController@store_detalle');
        Route::put('/guia/update_detalle/{id}', 'GuiasDespachoController@update_detalle');
        Route::delete('/guia/detalle/{id}', 'GuiasDespachoController@destroy_detalle');
        Route::get('/guia/guia_desde_ot/{id}', 'GuiasDespachoController@guia_desde_ot')->name('guia.guia_desde_ot');
        Route::get('/guia/get_client_data/{id}/{tipo}', 'GuiasDespachoController@get_client_data');
        Route::get('/guia/validar_guia/{id}', 'GuiasDespachoController@validar_guia');


        // DOCUMENTOS DE TERCEROS
        Route::get('/docs3/get_docs3_dia', 'DocumentoTercerosController@get_docs3_dia')->name('docs3.get_docs3_dia');
        Route::get('/docs3/get_docs3_bsale/{year}/{mes}', 'DocumentoTercerosController@get_docs3_bsale')->name('docs3.get_docs3_bsale');
        Route::get('/docs3/get_docs_pdf_bsale', 'DocumentoTercerosController@get_docs_pdf_bsale')->name('docs3.get_docs_pdf_bsale');
        Route::get('/docs3/dataTerceros/{documento?}', 'DocumentoTercerosController@dataTerceros')->name('docs3.dataTerceros');
        Route::get('/docs3', 'DocumentoTercerosController@index')->name('docs3.index');
        Route::get('/docs3/get_client_data/{id}/{tipo}', 'DocumentoTercerosController@get_client_data');
        Route::get('/docs3/get_client_data2/{id}/', 'DocumentoTercerosController@get_client_data2');
        Route::get('/documento_tercero/guardar_pago/{id}/{monto}/{fecha}/{tipo}', 'DocumentoTercerosController@guardar_pago');


        //RUTAS RENDICIONES
        Route::get('/rendicion/detalle/{id}', 'RendicionController@detalle')->name('rendicion.detalle');
        Route::post('/rendicion/store_detalle', 'RendicionController@store_detalle');
        Route::put('/rendicion/update_detalle/{id}', 'RendicionController@update_detalle');
        Route::delete('/rendicion/detalle/{id}', 'RendicionController@destroy_detalle');
        Route::get('/rendicion/datatable', 'RendicionController@datatable')->name('rendicion.datatable');
        Route::post('/rendicion/subir_foto', 'RendicionController@subir_fotos')->name('rendicion.subir_foto');
        Route::post('/rendicion/subir_img_rendicion', 'RendicionController@subir_img_rendicion')->name('rendicion.subir_img_rendicion');
        Route::get('/rendicion/vobo1/{id}', 'RendicionController@dar_vobo1')->name('rendicion.dar_vobo1');
        Route::get('/rendicion/rechazo_vobo1/{id}', 'RendicionController@rechazo_vobo1')->name('rendicion.rechazo_vobo1');
        Route::get('/rendicion/vobo2/{id}', 'RendicionController@dar_vobo2')->name('rendicion.dar_vobo2');
        Route::get('/rendicion/enviar/{id}', 'RendicionController@enviar')->name('rendicion.enviar');
        Route::get('/rendicion/fecha_pago/{id}', 'RendicionController@fecha_pago')->name('rendicion.fecha_pago');
        
        Route::get('/rendicion/tipo_rendiciones', 'RendicionController@tipo_rendiciones')->name('rendicion.tipo_rendiciones');
        Route::post('/rendicion/store_tipo', 'RendicionController@store_tipo')->name('rendicion.store_tipo');
        Route::post('/rendicion/update_tipo/{id}', 'RendicionController@update_tipo')->name('rendicion.update_tipo');
        Route::get('/rendicion/tipo/{id}', 'RendicionController@show_tipo')->name('rendicion.show_tipo');
        Route::get('/rendicion/rendicion_pdf/{id}', 'RendicionController@rendicion_pdf')->name('rendicion.rendicion_pdf');
        

        // RUTAS OTs
         
        Route::get('/ots_tickets', 'TicketOtController@tickets')->name('ots.tickets');

        Route::get('/ots/crear/{ticket}', 'TicketOtController@create_from_ticket')->name('ots.crear');
        Route::get('/ots/trabajos/{id}', 'TicketOtController@trabajos')->name('ots.trabajos');
        Route::get('/ots/equipos/{id}', 'TicketOtController@equipos')->name('ots.equipos');
        Route::get('/ots/comentarios/{id}', 'TicketOtController@comentarios')->name('ots.comentarios');
        Route::post('/ots/cierre/{id}', 'TicketOtController@cierre_ot')->name('ots.cierre');
        Route::post('/ots/cerrar_ot/{id}', 'TicketOtController@cerrar_ot')->name('ots.cerrar_ot');
        Route::get('/ots/imagenes/{ot}', 'TicketOtController@imagenes_ot')->name('ots.imagenes');
        Route::get('/ots/imagenes_del/{id}', 'TicketOtController@imagenes_ot_del')->name('ots.imagenes_del');
        Route::get('/ots/datos_cierre/{ticket}', 'TicketOtController@datos_cierre')->name('ots.datos_cierre');
        Route::get('/ots_datatable', 'TicketOtController@dataOts')->name('ots.datatable');
        Route::post('/ots_grabar_valor', 'TicketOtController@grabar_valor')->name('ots.grabar_valor');
        Route::post('/ots_grabar_cobrable', 'TicketOtController@grabar_cobrable')->name('ots.grabar_cobrable');
        Route::post('/ots_grabar_facturado', 'TicketOtController@grabar_facturado')->name('ots.grabar_facturado');
        Route::post('/ots_grabar_notificado', 'TicketOtController@grabar_notificado')->name('ots.grabar_notificado');
        Route::get('/ots_ver_factura/{id}', 'TicketOtController@ver_factura');

        Route::post('/ots/subir_foto', 'TicketOtController@subir_fotos')->name('ots.subir_foto');
        Route::post('/ots/elimina_equipo', 'TicketOtController@elimina_equipo')->name('ots.elimina_equipo');
        Route::post('/ots/elimina_trabajo', 'TicketOtController@elimina_trabajo')->name('ots.elimina_trabajo');
        Route::get('/otequipo/check_equipos/{id}/{statuss}', 'TicketOtController@check_equipos')->name('otequipo.check_equipos');
        Route::get('/ots_ver_mis_ot', 'TicketOtController@ver_mis_ot')->name('ots.ver_mis_ot');

            //dashboard ot
        Route::get('/ots/dashboard_tecnico', 'view_tickets_ot_tecnicoController@index')->name('ots.dashboard');


        /**============================ RUTAS FERMIN ============================== */
        
        Route::resource('contacto_factibilidad', 'Contacto_FactibilidadController');
        Route::resource('estados','EstadoController');
        Route::resource('planes','PlanController');
        Route::resource('tipo_clientes','Mantenedor_Tipo_ClienteController');
        Route::resource('comentarios','ComentarioController');
        Route::resource('usuarios','Usuario_Controller');
        Route::resource('comentarios_factibilidades','Comentario_FactibilidadController');
        Route::resource('preventa_factibilidades','PreventaFactibilidadController');
        Route::resource('estados_contrato','EstadoContratoController');


        Route::get('estados/tipo/{tipo}','EstadoController@estado_por_tipo');
        
        Route::get('contacto_factibilidad/{desde}/{hasta}','Contacto_FactibilidadController@cargar_factibilidades');

        Route::post('upload','ArchivoCotizacionController@upload');
        Route::post('archivo_cotizacion/{id}/eliminar','ArchivoCotizacionController@eliminar');


        /**============================ TICKETS =================================== */
        Route::resource('tickets','TicketController');
        Route::resource('ticket_estado','TicketEstadoController');
        Route::get('/calendario','TicketController@calendario')->name('tickets.calendario');
        Route::get('/eventos/calendario','TicketController@tickets_fecha_evento')->name('tickets.eventos.calendario');
        Route::get('/usuarios/nivel_usuario/{nivel_id}','Usuario_Controller@usuarios_nivel')->name('usuarios.nivel');
        Route::put('/ticket/{id}/actualizar','TicketController@actualizar')->name('tickets.actualizar');
        Route::get('/ticket/{id}/resumen_historico','TicketController@resumen_historico');
        Route::post('/ticket/checklist/{id}','TicketController@checklist');
        Route::post('/ticket/subir_archivos','TicketController@subir_archivos')->name('ticket/subir_archivos');
        Route::put('/ticket/show', 'TicketController@lista_filtro')->name("/ticket/show");

        Route::post('/set_latitud_servicio', 'ServicioController@set_latitud_servicio');
        Route::post('/set_longitud_servicio', 'ServicioController@set_longitud_servicio');

        Route::get('/ticket_horarios','TicketController@bloques_horarios');
        Route::post('/ticket/{ticket_id}/comentar','TicketController@agregar_comentario');

         Route::get('/rpt_ots','TicketOtController@rpt_ots');
         
        /**============================ TICKETS =================================== */

        /**============================ TICKETS CALENDARIO =================================== */
        Route::post('/ticket_calendario','TicketController@crear_actualizar_ticket_calendario');
        /**============================ TICKETS CALENDARIO =================================== */


        /**============================ PROYECTOS - RECETAS =================================== */
        Route::resource('proyectos','ProyectoController');
        Route::get('/proyectos_datatable', 'ProyectoController@datatable')->name('proyectos.datatable');

        Route::resource('recetas','RecetaController');
        Route::get('/recetas_datatable', 'RecetaController@datatable')->name('recetas.datatable');

        Route::get('/receta/generar_oc/{id}', 'RecetaController@generar_oc');
        Route::post('/receta/grabar_oc_receta', 'RecetaController@grabar_oc_receta');
        
        Route::post('/receta_equipos', 'RecetaController@store_equipo');
        Route::put('/receta_equipos/{id}', 'RecetaController@update_equipo');
        Route::delete('/receta_equipos/{id}', 'RecetaController@destroy_equipo');
        Route::get('/receta/ocs/{id}', 'RecetaController@receta_ocs');
        Route::get('/receta/equipos/{id}', 'RecetaController@receta_equipos');

        /**============================ PROYECTOS - RECETAS =================================== */


        /**============================ RUTAS CLIENTES  Y SERVICIOS ============================== */

         Route::get('/UpdateMasiva', 'UpdateMasivaController@update_detalles')->name('UpdateMasiva');

        Route::get('/get_clientes', 'ClienteController@getClientes')->name('get_clientes');
        Route::get('/clientes/servicios/{cliente}', 'ClienteServicioController@servicios');
        Route::get('/clientes/tickets/{cliente}', 'ClienteServicioController@tickets');
        Route::post('/guardar_cliente', 'ClienteController@storeAjax');
        Route::get('/clientes/ciudad/{region}', 'ClienteController@getCiudades');
        Route::get('/clientes_load', 'ClienteController@getClienteSelect');
        Route::get('/clientes/existe/{rut}', 'ClienteController@buscaCliente');
        Route::get('/clientes/resumen/{cliente}', 'ClienteController@resumen')->name('clientes_resumen');

        Route::get('/clientes/docs_extras/{cliente}', 'ClienteServicioController@filtrarDocsExtras');
        Route::get('/clientes/docs_pagados/{cliente}', 'ClienteServicioController@filtrarDocPagados');
        Route::get('/clientes/docget_movimientos_macs_emitidos/{cliente}', 'ClienteServicioController@filtrarFacturas');

        Route::get('/informes/lista_clientes', 'ClienteController@dashboard')->name('informes/lista_clientes');
        Route::get('/informes/informacion_comercial', 'ClienteController@informacion_comercial')->name('informes/informacion_comercial'); // 11/4/2021

        Route::get('/contactos/lista/{cliente}', 'ContactoController@getContactos');
        Route::get('/contactos/lista2/{cliente}', 'ContactoController@getContactos2');
        Route::get('/contactos/select/{cliente}', 'ContactoController@selectContactos');
        Route::get('/tipo_factura/select/{tipo}', 'ServicioController@selectTipoCobro');

        Route::get('/servicios_datatable/{rut?}', 'ServicioController@datatable')->name('servicios.datatable');
        Route::get('/servicios/historial/{id}', 'ServicioController@historial')->name('servicios.historial');
        Route::get('/servicios/tipo_servicio/{tipo}/{prods?}', 'ServicioController@tipoServicio');
        Route::post('/servicios/filtro', 'ServicioController@lista_filtro');
        Route::post('/servicios/ppoe', 'ServicioController@usuarioPppoe');
        Route::get('/servicios/tickets/{servicio}', 'ServicioController@tickets');
        Route::get('/logs/eventos', 'LogEventoController@show');
       // Route::get('/servicios/lista_informe', 'ServicioController@lista_informe')->name('/servicios/lista_informe');
        Route::get('/informes/lista_servicios', 'ServicioController@lista_informe')->name('/informes/lista_servicios');

  // ****************  HOME *************************************

        Route::get('/main', 'HomeController@index')->name("main");
        Route::get('/minor', 'HomeController@index')->name("minor");

        Route::get('/home', 'HomeController@index')->name('home');


        // ************** CLIENTES **********
        
        Route::get('/cliente/{id?}', 'ClienteController@showClase')->name('cliente');
        
        // *********************** MANTENEDORES  ***********************

        Route::get('/mantenedores/bodegas', 'mantenedor_bodegaController@show')->name('mantenedores/bodegas');
        Route::get('/mantenedores/bodegas_nuevo', 'mantenedor_bodegaController@nuevo')->name('mantenedores/bodegas_nuevo');
        Route::post('/mantenedores/bodegas_guardar', 'mantenedor_bodegaController@guardar')->name('mantenedores/bodegas_guardar');
        Route::get('/mantenedores/bodegas_editar/{id}', 'mantenedor_bodegaController@editar')->name('mantenedores/bodegas_editar');
        Route::post('/mantenedores/bodegas_modificar', 'mantenedor_bodegaController@modificar')->name('mantenedores/bodegas_modificar');
        Route::get('/mantenedores/bodegas_eliminar/{id}', 'mantenedor_bodegaController@eliminar')->name('mantenedores/bodegas_eliminar');
        Route::get('/mantenedores/bodegas_principales', 'mantenedor_bodegaController@bodegasPrincipales');

        Route::get('/mantenedores/costos', 'mantenedor_costoController@show')->name('mantenedores/costos');
        Route::get('/mantenedores/costos_nuevo', 'mantenedor_costoController@nuevo')->name('mantenedores/costos_nuevo');
        Route::post('/mantenedores/costos_guardar', 'mantenedor_costoController@guardar')->name('mantenedores/costos_guardar');
        Route::get('/mantenedores/costos_editar/{id}', 'mantenedor_costoController@editar')->name('mantenedores/costos_editar');
        Route::post('/mantenedores/costos_modificar', 'mantenedor_costoController@modificar')->name('mantenedores/costos_modificar');
        Route::get('/mantenedores/costos_eliminar/{id}', 'mantenedor_costoController@eliminar')->name('mantenedores/costos_eliminar');

        Route::get('/mantenedores/proveedores', 'mantenedor_proveedorController@show')->name('mantenedores/proveedores');
        Route::get('/mantenedores/proveedores_nuevo', 'mantenedor_proveedorController@nuevo')->name('mantenedores/proveedores_nuevo');
        Route::post('/mantenedores/proveedores_guardar', 'mantenedor_proveedorController@guardar')->name('mantenedores/proveedores_guardar');
        Route::get('/mantenedores/proveedores_editar/{id}', 'mantenedor_proveedorController@editar')->name('mantenedores/proveedores_editar/');
        Route::post('/mantenedores/proveedores_modificar', 'mantenedor_proveedorController@modificar')->name('mantenedores/proveedores_modificar');
        Route::get('/mantenedores/proveedores_eliminar/{id}', 'mantenedor_proveedorController@eliminar')->name('mantenedores/proveedores_eliminar/');

        Route::get('/mantenedores/sites', 'mantenedor_siteController@show')->name('mantenedores/sites');
        Route::get('/mantenedores/sites_nuevo', 'mantenedor_siteController@nuevo')->name('mantenedores/sites_nuevo');
        Route::post('/mantenedores/sites_guardar', 'mantenedor_siteController@guardar')->name('mantenedores/sites_guardar');
        Route::get('/mantenedores/sites_editar/{id}', 'mantenedor_siteController@editar')->name('mantenedores/sites_editar');
        Route::post('/mantenedores/sites_modificar', 'mantenedor_siteController@modificar')->name('mantenedores/sites_modificar');
        Route::get('/mantenedores/sites_eliminar/{id}', 'mantenedor_siteController@eliminar')->name('mantenedores/sites_eliminar');

        Route::get('/mantenedores/productos', 'productoController@show')->name('mantenedores/productos');
        Route::get('/mantenedores/productos_nuevo', 'productoController@nuevo')->name('mantenedores/productos_nuevo');
        Route::post('/mantenedores/productos_guardar', 'productoController@guardar')->name('mantenedores/productos_guardar');
        Route::get('/mantenedores/productos_editar/{id}', 'productoController@editar')->name('mantenedores/productos_editar');
        Route::post('/mantenedores/productos_modificar', 'productoController@modificar')->name('mantenedores/productos_modificar');
        Route::post('/mantenedores/productos_agregar_archivos', 'productoController@subir_archivos')->name('mantenedores/productos_agregar_archivos');
         Route::get('/mantenedores/productos_eliminar/{id}', 'productoController@eliminar')->name('mantenedores/productos_eliminar');
        Route::get('/cargar_marcas_modelos/{id}', 'productoController@cargar_marcas_modelos')->name('cargar_marcas_modelos');
        Route::get('/nuevo_tipo_producto/{id}', 'productoController@nuevo_tipo_producto')->name('nuevo_tipo_producto');
        Route::get('/nueva_marca_producto/{id}', 'productoController@nueva_marca_producto')->name('nueva_marca_producto');
        Route::get('/nuevo_modelo_producto/{id}/{nombre}', 'productoController@nuevo_modelo_producto')->name('nuevo_modelo_producto');
        Route::get('/mantenedores/productos_stock_critico/{id}/{valor}', 'productoController@stock_critico')->name('mantenedores/productos_stock_critico');
        Route::get('/mantenedores/productos_nivel_critico/{id}/{valor}', 'productoController@nivel_critico')->name('mantenedores/productos_nivel_critico');


        Route::get('/mantenedores/marcas', 'mantenedor_marcaController@show')->name('mantenedores/marcas');
        Route::get('/mantenedores/marcas_nuevo', 'mantenedor_marcaController@nuevo')->name('mantenedores/marcas_nuevo');
        Route::post('/mantenedores/marcas_guardar', 'mantenedor_marcaController@guardar')->name('mantenedores/marcas_guardar');
        Route::get('/mantenedores/marcas_editar/{id}', 'mantenedor_marcaController@editar')->name('mantenedores/marcas_editar');
        Route::post('/mantenedores/marcas_modificar', 'mantenedor_marcaController@modificar')->name('mantenedores/marcas_modificar');
        Route::get('/mantenedores/marcas_eliminar/{id}', 'mantenedor_marcaController@eliminar')->name('mantenedores/marcas_eliminar');

        Route::get('/mantenedores/modelos', 'mantenedor_modelo_marcaController@show')->name('mantenedores/modelos');
        Route::get('/mantenedores/modelos_nuevo', 'mantenedor_modelo_marcaController@nuevo')->name('mantenedores/modelos_nuevo');
        Route::post('/mantenedores/modelos_guardar', 'mantenedor_modelo_marcaController@guardar')->name('mantenedores/modelos_guardar');
        Route::get('/mantenedores/modelos_editar/{id}', 'mantenedor_modelo_marcaController@editar')->name('mantenedores/modelos_editar');
        Route::post('/mantenedores/modelos_modificar', 'mantenedor_modelo_marcaController@modificar')->name('mantenedores/modelos_modificar');
        Route::get('/mantenedores/modelos_eliminar/{id}', 'mantenedor_modelo_marcaController@eliminar')->name('mantenedores/modelos_eliminar');

       Route::get('/mantenedores/planes', 'PlanController@index')->name('/mantenedores/planes');

       //dasg::get('/mantenedores/usuarios', 'Usuario_Controller@show')->name('mantenedores/usuarios');


       // inventarios, existencias, bodega

    Route::get('/inventarios/compras', 'compra_ingresoController@show')->name('/inventarios/compras');
        Route::get('/inventarios/compras_nuevo', 'compra_ingresoController@nuevo')->name('/inventarios/compras_nuevo');
        Route::post('/inventarios/compras_guardar', 'compra_ingresoController@guardar')->name('/inventarios/compras_guardar');
        Route::get('/inventarios/compras_guardar/home', 'compra_ingresoController@show')->name('/inventarios/compras_guardar/home');
        Route::get('/inventarios/compras_detalle_nuevo/{id_compra}', 'compra_ingreso_detalleController@nuevo')->name('/inventarios/compras_detalle_nuevo/'); //desde el listado para seguir completando >>
        Route::get('/detalle_nuevo', 'compra_ingreso_detalleController@nuevo2')->name('detalle_nuevo'); //desde el form nuevo
        Route::get('/inventarios/compras_detalle_busca_producto/{codigo}', 'compra_ingreso_detalleController@busca_prducto')->name('/inventarios/compras_detalle_busca_producto');
        Route::post('/inventarios/compras_detalle_nuevo/guardar', 'compra_ingreso_detalleController@guardar')->name('/inventarios/compras_detalle_nuevo/guardar');
        Route::get('/compras_detalle_eliminar/{codigo}', 'compra_ingreso_detalleController@eliminar')->name('/compras_detalle_eliminar');
        Route::get('/inventarios/compras_editar/{id}', 'compra_ingresoController@editar')->name('/inventarios/compras_editar');
        Route::post('/inventarios/compras_modificar', 'compra_ingresoController@modificar')->name('/inventarios/compras_modificar');
        Route::post('/compra_detalle_mac_guardar', 'compra_detalle_macController@guardar')->name('/compra_detalle_mac_guardar');
        Route::get('/inventarios/compras_finalizar/{id}', 'compra_ingresoController@finalizar')->name('/inventarios/compras_finalizar');
        Route::post('/inventarios/compras_agregar_archivos', 'compra_ingresoController@subir_archivos')->name('/inventarios/compras_agregar_archivos');

        Route::get('/inventarios/existencias', 'existenciaController@show')->name('/inventarios/existencias');
        Route::get('/inventarios/get_mac/{producto_id}/{bodega_id}', 'existenciaController@get_mac')->name('/inventarios/get_mac');
        Route::get('/inventarios/get_movimientos/{producto_id}/{bodega_id}', 'existenciaController@get_movimientos')->name('/inventarios/get_movimientos');
        Route::get('/inventarios/get_movimientos_mac/{mac_serie}/{bodega_id}', 'existenciaController@get_movimientos_mac')->name('/inventarios/get_movimientos_mac');
        Route::post('/ajuste_stock', 'existenciaController@ajuste_stock')->name('/ajuste_stock');
        Route::post('/traslado_stock', 'existenciaController@traslado_stock')->name('/traslado_stock');

        Route::get('/inventarios/traslados', 'existencias_trasladoController@show')->name('/inventarios/traslados');
        Route::get('/inventarios/traslado_nuevo', 'existencias_trasladoController@nuevo')->name('/inventarios/traslado_nuevo');
        Route::get('/inventarios/traslado_combo/{tipo_bodega}', 'existencias_trasladoController@combo')->name('/inventarios/traslado_combo'); //xq no se pueden hacer traslados entre un mismo tipo de bodega
        Route::post('/inventarios/traslado_guardar', 'existencias_trasladoController@guardar')->name('/inventarios/traslado_guardar');
        Route::post('/inventarios/traslado_detalle_guardar', 'existencias_trasladoController@guardar_detalle')->name('/inventarios/traslado_detalle_guardar');
        Route::get('inventarios/traslado_finalizar/{traslado_id}', 'existencias_trasladoController@finalizar')->name('/inventarios/traslado_finalizar');
        Route::get('inventarios/traslado_continuar/{traslado_id}', 'existencias_trasladoController@continuar')->name('/inventarios/traslado_continuar');

       Route::get('/inventarios/rma', 'existencia_rmaController@show')->name('/inventarios/rma');
       Route::post('/inventarios/rma_guardar', 'existencia_rmaController@guardar')->name('/inventarios/rma_guardar');
       Route::post('/inventarios/rma_actualizar', 'existencia_rmaController@actualizar')->name('/inventarios/rma_actualizar');



       Route::get('/inventarios/entrega_equipo', 'existencias_trasladoController@entrega_equipo')->name('/inventarios/entrega_equipo');
       Route::get('/inventarios/devolucion_equipo', 'existencias_trasladoController@devolucion_equipo')->name('/inventarios/devolucion_equipo');
       Route::get('/inventarios/carga_stock/{id_bodega}', 'existencias_trasladoController@carga_inventarios')->name('/inventarios/carga_stock');
       Route::get('/inventarios/cargar_servicios/{id_cliente}', 'existencias_trasladoController@cargar_servicios')->name('/inventarios/cargar_servicios/');
       Route::get('/inventarios/servicios/{rut}', 'existencias_trasladoController@cargar_servicios_2')->name('/inventarios/servicios');
       Route::post('/inventarios/entrega_equipos_guardar', 'existencias_trasladoController@entrega_equipos_guardar')->name('/inventarios/entrega_equipos_guardar');

       Route::get('/inventarios/stock_inicial', 'existenciaController@stock_inicial')->name('/inventarios/stock_inicial');
       Route::post('/inventarios/stock_inicial/guardar', 'existenciaController@stok_inicial_guardar')->name('/inventarios/stock_inicial/guardar');
       Route::post('/inventarios/stock_inicial_mac_guardar', 'existenciaController@stock_inicial_mac_guardar')->name('/inventarios/stock_inicial_mac_guardar');
       Route::get('/inventarios/busca_producto/{codigo}/{bodega}', 'existenciaController@busca_prducto')->name('/inventarios/busca_producto');

       // facturacion 

       Route::get('/facturacion/nota_de_venta', 'nota_de_ventaController@show')->name('/facturacion/nota_de_venta');
       Route::get('/facturacion/nota_de_venta_nuevo', 'nota_de_ventaController@nuevo')->name('/facturacion/nota_de_venta_nuevo');
       Route::post('/facturacion/nota_de_venta_guardar', 'nota_de_ventaController@guardar')->name('/facturacion/nota_de_venta_guardar');
       // el guardar2 corresponde a update/modificar
       Route::post('/facturacion/nota_de_venta_guardar2', 'nota_de_ventaController@guardar2')->name('/facturacion/nota_de_venta_guardar2');
       Route::get('/facturacion/facturar_nota_venta/{id_nota_venta}/{modo}', 'facturaController@facturar_nota_venta')->name('/facturacion/facturar_nota_venta');
       Route::get('/facturacion/nota_de_venta_editar/{id_nota_venta}', 'nota_de_ventaController@editar')->name('/facturacion/nota_de_venta_nuevo/editar');
       Route::get('/facturacion/enviar_documento/{id_factura}', 'facturaController@enviar_documento')->name('/facturacion/enviar_documento');
       Route::get('/facturacion/eliminar_nv/{id_factura}', 'nota_de_ventaController@eliminar_nv')->name('/facturacion/eliminar_nv');
       Route::get('/facturacion/morosidades', 'facturaController@morosidades')->name('/facturacion/morosidades');
       Route::get('/facturacion/facturas', 'facturaController@show')->name('/facturacion/facturas');
       Route::post('/facturacion/lista_filtro', 'facturaController@lista_filtro')->name("/facturacion/lista_filtro");
    Route::post('/facturacion/lista_filtro_nv', 'nota_de_ventaController@lista_filtro')->name("/facturacion/lista_filtro_nv");
      Route::post('/facturacion/lista_filtro', 'facturaController@lista_filtro')->name("/facturacion/lista_filtro");
      Route::get('/facturacion/lista_filtro2/{rut_cliente}', 'facturaController@lista_filtro2')->name("/facturacion/lista_filtro2");
       Route::get('/facturacion/guardar_pago/{id_factura}/{monto}/{fecha_pago}/{tipo_pago}', 'facturaController@guardar_pago')->name('/facturacion/guardar_pago');
    Route::get('/facturacion/eliminar_pago/{id_pago}', 'facturaController@eliminar_pago')->name('/facturacion/eliminar_pago');
    Route::get('/facturacion/rpt_pagos', 'facturaController@rpt_pagos')->name('/facturacion/rpt_pagos');
    Route::post('/facturacion/rpt_pagos_filtro/', 'facturaController@rpt_pagos_filtro')->name('/facturacion/rpt_pagos_filtro');

    Route::get('/facturacion/rpt_dte', 'facturaController@rpt_dte')->name('/facturacion/rpt_dte');
    Route::post('/facturacion/rpt_dte_filtro/', 'facturaController@rpt_dte_filtro')->name('/facturacion/rpt_dte_filtro');


    Route::get('/facturacion/deudas', 'DeudasController@show')->name('/facturacion/deudas');
    Route::post('/facturacion/guardar_nc', 'facturaController@guardar_nc')->name('/facturacion/guardar_nc');
     Route::post('/facturacion/guardar_nc_prueba', 'facturaController@guardar_nc_pruebas')->name('/facturacion/guardar_nc_prueba');
    Route::get('/facturacion/guardar_nd/{id_devolucion}', 'facturaController@guardar_nd')->name('/facturacion/guardar_nd');
     Route::get('/facturacion/incobrable/{id_factura}/{incobrable}', 'facturaController@incobrable')->name('/facturacion/incobrable/');
    //incobrable/"++"/"+

    //*******masiva ******
    Route::get('/facturacion/masiva', 'facturaController@masiva_index')->name('/facturacion/masiva');
    Route::post('/facturacion/masiva_get/', 'facturaController@masiva_get')->name('/facturacion/masiva_get');
    Route::post('/facturacion/facturar_masiva', 'facturaController@facturar_masiva')->name('/facturacion/facturar_masiva');


    /**=========== DASGHBOARD ============ */

    Route::get('/dashboard/factibilidades', 'Contacto_FactibilidadController@dashboard')->name('/dashboard/factibilidades');
    Route::get('/dashboard/tickets', 'TicketController@dashboard')->name('/dashboard/tickets');

    // Ruta para obtener los datos filtrados por técnico vía AJAX
Route::get('/obtener-datos-tecnico','TicketController@obtenerDatosPorTecnico')->name('/dashboard/tickets_tecnico');
    /**=========== DASGHBOARD ============ */

    /**=========== Rutas FACTIBILIDADES ============ */
       Route::get('/factibilidades', 'Contacto_FactibilidadController@vista')->name('factibilidades');
       Route::get('/factibilidades/{id}', 'Contacto_FactibilidadController@ver')->name('factibilidades.ver');
       Route::get('/torres','mantenedor_siteController@index')->name('/torres');
       Route::get('/contacto_factibilidades/{id}/comentarios','Contacto_FactibilidadController@comentarios');
       Route::get('/contacto_factibilidades/excel/{desde}/{hasta}','Contacto_FactibilidadController@excel');
       Route::get('/contacto_factibilidades/{codigo}/servicios','Contacto_FactibilidadController@servicios');
       /**=========== Rutas Fermin ============ */



});

Route::get('/logout', function () {

    Auth::logout();

    return redirect('login');
})->name('auth_logout');


