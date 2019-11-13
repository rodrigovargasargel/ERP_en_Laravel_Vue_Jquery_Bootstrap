<?php

namespace App\Http\Controllers;

use App\existencias_traslados;
use App\mantenedor_bodega;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class existencias_trasladoController extends Controller
{
    public function show(){
        $consulta=existencias_traslados::all();
        return view('inventarios.traslados', ['consulta'=>$consulta]);
    }

    public function nuevo(){
        if ((Auth::user()->tipo_usuario == 0 )||(Auth::user()->tipo_usuario == 1)){

            $bodegas=mantenedor_bodega::all();
        }
        else{
            $bodegas=mantenedor_bodega::query()->where('personal_id','=',Auth::user()->id)->get();
        }

        $bodegas2=mantenedor_bodega::all();

        return view('inventarios.traslado_nuevo', ['bodegas'=>$bodegas, 'bodegas2'=>$bodegas2]);
    }

    public function guardar(Request $request){
        $hoy = date('Y-m-d H:i:s');
        $request->validate([
            'bodega_origen'=>'required',
            'bodega_destino'=>'required',
            'motivo'=>'required',

        ]);

        $sql = new existencias_traslados();
        $sql->fecha = $hoy;
        $sql->bodega_origen_id = $request->bodega_origen;
        $sql->bodega_destino_id = $request->bodega_destino;
        $sql->motivo = $request->motivo;
        $sql->estado = 1;
        $sql->usuario_id = Auth::user()->id;

        $sql->save();

        return redirect()->route('inventarios/traslados');
    }
}
