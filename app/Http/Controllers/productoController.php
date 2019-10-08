<?php

namespace App\Http\Controllers;

use App\producto;
use Illuminate\Http\Request;

class productoController extends Controller
{
    public function show()
    {
        $consulta=producto::all();
       // dd($consulta->proveedor->nombre);
      //  dd($consulta);
        return view('mantenedores.productos.productos', ['consulta'=>$consulta]);
    }
}
