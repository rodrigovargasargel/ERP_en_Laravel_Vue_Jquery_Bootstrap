<?php

namespace App\Http\Controllers;

use App\deudas2;
use App\Models\Cliente;
use Illuminate\Http\Request;

class deudas2Controller extends Controller
{
    public function show(){
        $clientes = Cliente::query()->orderBy('nombre', 'asc')->get();
        $deudas=deudas2::query()->where('Deuda','>',1)->get();
        //->where('FechaFacturacion','>=','2020-01-01')
        //dd($deudas[0]->Deuda);
        return view('facturacion.deudas',['facturas'=>$deudas,'clientes'=>$clientes]);
    }
}
