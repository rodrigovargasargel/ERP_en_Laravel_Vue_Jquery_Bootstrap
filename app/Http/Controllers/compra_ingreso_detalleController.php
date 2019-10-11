<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class compra_ingreso_detalleController extends Controller
{
    public function nuevo($compra_id){
        return view('inventarios.compras_detalle_nuevo',['compra_id'=>$compra_id]);
    }
}
