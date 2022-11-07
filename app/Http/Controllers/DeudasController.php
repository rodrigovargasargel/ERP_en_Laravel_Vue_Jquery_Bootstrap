<?php

namespace App\Http\Controllers;
use App\Deudas;

use Illuminate\Http\Request;

class DeudasController extends Controller
{
    
    public function show(){

          $morosidades=Deudas::query()->get();
    //dd($morosidades); 
    return view('facturacion.deudas',['facturas'=>$morosidades]);
    }
 
}
