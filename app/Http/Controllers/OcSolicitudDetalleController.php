<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\OcSolicitudDetalle;
use Illuminate\Http\Request;

class OcSolicitudDetalleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function productos($id)
    {
        $productos = OcSolicitudDetalle::select('id', 'productos_id', 'cantidad', 'producto_nombre')->where('oc_solicitud_id', $id)->get();
        return DataTables::of($productos)
                    ->editColumn('productos_id', function ($t) {
                        return @$t->productos->marca->nombre." " .@$t->productos->modelo->nombre;
                })->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\OcSolicitudDetalle  $ocSolicitudDetalle
     * @return \Illuminate\Http\Response
     */
    public function show(OcSolicitudDetalle $ocSolicitudDetalle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\OcSolicitudDetalle  $ocSolicitudDetalle
     * @return \Illuminate\Http\Response
     */
    public function edit(OcSolicitudDetalle $ocSolicitudDetalle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\OcSolicitudDetalle  $ocSolicitudDetalle
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OcSolicitudDetalle $ocSolicitudDetalle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\OcSolicitudDetalle  $ocSolicitudDetalle
     * @return \Illuminate\Http\Response
     */
    public function destroy(OcSolicitudDetalle $ocSolicitudDetalle)
    {
        //
    }
}
