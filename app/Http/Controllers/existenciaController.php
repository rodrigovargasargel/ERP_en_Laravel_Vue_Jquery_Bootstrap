<?php

namespace App\Http\Controllers;

use App\compra_detalle_mac;
use App\existencia_movimiento;
use Illuminate\Http\Request;
use App\existencia;
use Illuminate\Support\Collection as RV_coleccion;
class existenciaController extends Controller
{
    public function show(){

        $consulta=existencia::with('bodega')->with('producto')->selectRaw("bodega_id, producto_id, sum(cantidad) as total")->groupBy('bodega_id')->groupBy('producto_id')->get();
        if($consulta->count() > 0 ) {
            for($i=0; $i < $consulta->count(); $i++)
            {
                $bodega = collect($consulta[$i]->bodega);
                $producto = collect($consulta[$i]->producto);
                $tipo = collect($consulta[$i]->producto->tipo_producto);
                $marca = collect($consulta[$i]->producto->marca);
                $modelo = collect($consulta[$i]->producto->modelo);
               //  $mac=collect($consulta[$i]->producto->detalle_mac);
                $coleccion_detalle = RV_coleccion::make($consulta, $bodega,$producto,  $tipo, $marca, $modelo);

            }
           // dd($coleccion_detalle);

        }
        else{
            $coleccion_detalle='No hay Registros';
        }

        return view('inventarios.existencias', ['consulta'=>$coleccion_detalle]);
    }
    public function get_mac($producto_id, $bodega_id){
        $mac=existencia::query()->where('producto_id','=',$producto_id)->where('bodega_id','=',$bodega_id)->get();

        if ($mac)
        {
           // dd($mac);
            return response()
                ->json(["mac"=>$mac]);

        }
        else{
            return response()
                ->json(['error'=>true]);
        }
    }
    public function get_movimientos($producto_id, $bodega_id){
        $mac=existencia_movimiento::query()->where('producto_id','=',$producto_id)->where('bodega_destino_id','=',$bodega_id)->get();

        if ($mac)
        {
            // dd($mac);
            return response()
                ->json(["mac"=>$mac]);

        }
        else{
            return response()
                ->json(['error'=>true]);
        }
    }

}
