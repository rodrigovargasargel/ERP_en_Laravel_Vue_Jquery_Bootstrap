<?php

namespace App\Http\Controllers;

//use App\Cliente;
use App\factura;
use App\mantenedor_tipo_pago_bsale;
use App\Models\Cliente;
use App\nota_de_venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

use App\Helpers\uf;



class nota_de_ventaController extends Controller
{
    public function show(){
       // $facturas=factura::query()->with('nota_venta')->orderBy('id','desc')->get();
      //  dd($facturas[0]);
        $consulta=nota_de_venta::query()->with('nota_venta_detalle')->with('responsable')->with('cliente')->with('factura')->orderBy('id', 'desc')->get();

      //  dd($consulta[0]);
        return view('facturacion.nota_de_venta',['consulta'=>$consulta] );

    }

    public function nuevo()
    {
        $ufi = new Uf;
       $uf= $ufi->getValue();
       //$uf=$ufi->getValue();
       //$uf=28493;
        $clientes=Cliente::query()->orderBy('nombre','asc')->get();
       $tipo_pago_bsale=mantenedor_tipo_pago_bsale::query()->where('activo','=',1)->get();
        return view('facturacion.nota_de_venta_nuevo',['clientes'=>$clientes,'tipo_pago_bsale'=>$tipo_pago_bsale,'uf'=>$uf] );

    }
}
