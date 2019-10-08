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
///mantenedores/bodegas_editar/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/main', 'HomeController@index')->name("main");
Route::get('/minor', 'HomeController@minor')->name("minor");

//Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/cliente', 'ClienteController@showClase')->name('cliente');
Route::get('/mantenedores/bodegas', 'mantenedor_bodegaController@show')->name('mantenedores/bodegas');
Route::get('/mantenedores/bodegas_nuevo', 'mantenedor_bodegaController@nuevo')->name('mantenedores/bodegas_nuevo');
Route::post('/mantenedores/bodegas_guardar', 'mantenedor_bodegaController@guardar')->name('mantenedores/bodegas_guardar');
Route::get('/mantenedores/bodegas_editar/{id}', 'mantenedor_bodegaController@editar')->name('mantenedores/bodegas_editar');
Route::post('/mantenedores/bodegas_modificar', 'mantenedor_bodegaController@modificar')->name('mantenedores/bodegas_modificar');
Route::get('/mantenedores/bodegas_eliminar/{id}', 'mantenedor_bodegaController@eliminar')->name('mantenedores/bodegas_eliminar');

Route::get('/mantenedores/proveedores', 'mantenedor_proveedorController@show')->name('mantenedores/proveedores');
Route::get('/mantenedores/proveedores_nuevo', 'mantenedor_proveedorController@nuevo')->name('mantenedores/proveedores_nuevo');
Route::post('/mantenedores/proveedores_guardar', 'mantenedor_proveedorController@guardar')->name('mantenedores/proveedores_guardar');
Route::get('/mantenedores/proveedores_editar/{id}', 'mantenedor_proveedorController@editar')->name('mantenedores/proveedores_editar/');
Route::post('/mantenedores/proveedores_modificar', 'mantenedor_proveedorController@modificar')->name('mantenedores/proveedores_modificar');
Route::get('/mantenedores/proveedores_eliminar/{id}', 'mantenedor_proveedorController@eliminar')->name('mantenedores/proveedores_eliminar/');

Route::get('/mantenedores/sites', 'mantenedor_siteController@show')->name('mantenedores/sites');

