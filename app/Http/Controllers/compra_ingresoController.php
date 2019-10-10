<?php

namespace App\Http\Controllers;

use App\compra_ingreso;
use App\mantenedor_bodega;
use App\mantenedor_costo;
use App\mantenedor_proveedor;
use App\mantenedor_tipo_proveedor;
use Illuminate\Http\Request;

class compra_ingresoController extends Controller
{
    public function show(){
        $consulta=compra_ingreso::all();
        return view('inventarios.compras',['consulta'=>$consulta]);
    }
    public function nuevo(){
        $proveedores=mantenedor_proveedor::all();
        $costos=mantenedor_costo::all();
        $bodegas=mantenedor_bodega::all();
        $tipos_doc=mantenedor_tipo_proveedor::all();

        return view('inventarios.compras_nuevo',['proveedores'=>$proveedores,'costos'=>$costos,'bodegas'=>$bodegas,'tipos_doc'=>$tipos_doc]);

    }

    public function guardar(Request $request){

    }
}
