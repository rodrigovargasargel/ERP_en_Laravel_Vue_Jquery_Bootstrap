f<?php

namespace App\Http\Controllers;

use App\deudas2;
use App\factura;
use App\view_facturas_no_pagadas;
use App\Models\Cliente;
use Illuminate\Http\Request;

class deudas2Controller extends Controller
{
    public function show(){
        set_time_limit(0);
        $time_limit = ini_get('max_execution_time');
        $memory_limit = ini_get('memory_limit');

        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $clientes = Cliente::query()->orderBy('nombre', 'asc')->get();
       // $deudas=deudas2::query()->where('Deuda','>',1)->get();
        $morosidades=factura::query()->with('detalle')->with('cliente')->with('clasificacion')->with('pagos')->with('devoluciones')->where('EstatusFacturacion','!=',0)->orderBy('Id','Asc')->get();
        $morosidades=vi
        //dd($morosidades);
        set_time_limit($time_limit);
        ini_set('memory_limit', $memory_limit);
        return view('facturacion.deudas',['facturas'=>$morosidades,'clientes'=>$clientes]);
    }
}
