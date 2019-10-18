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
       // dd($consulta[0]->centro_costo);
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
        session_start();
        $request->validate([
            'tipo_doc'=>'required',
            'num_doc'=>'required|numeric',
            'fecha_emision'=>'required|date',
            'fecha_venc'=>'date',
            'total_neto'=>'required|numeric',
            'proveedor'=>'required|numeric',
            'bodega'=>'required|numeric',
        ]);

        $sql=new compra_ingreso;
        $sql->numero_documento=$request->num_doc;
        $sql->fecha_emision=$request->fecha_emision;
        $sql->fecha_vencimiento=$request->fecha_venc;
        $sql->detalle=$request->obs;
        $sql->proveedor_id=$request->proveedor;
        $sql->centro_costo_id=$request->costo;
        $sql->tipo_documento_id=$request->tipo_doc;
        $sql->mantenedor_bodegas_id=$request->bodega;
        $sql->total_documento=$request->total_neto;
        $sql->estado_id=1;
        $sql->save();
        $_SESSION['id_compra']=$sql->id;

        //return redirect()->route('inventarios/compras');
        return redirect()->route('detalle_nuevo');
    }

    public function editar($id){
        $consulta=compra_ingreso::query()->where('id','=',$id)->first();
        $proveedores=mantenedor_proveedor::all();
        $costos=mantenedor_costo::all();
        $bodegas=mantenedor_bodega::all();
        $tipos_doc=mantenedor_tipo_proveedor::all();

        return view('inventarios.compras_editar',['consulta'=>$consulta,'proveedores'=>$proveedores,'costos'=>$costos,'bodegas'=>$bodegas,'tipos_doc'=>$tipos_doc]);

    }
    public function modificar(Request $request){

        $request->validate([
            'tipo_doc'=>'required',
            'num_doc'=>'required|numeric',
            'fecha_emision'=>'required|date',
            'fecha_venc'=>'date',
            'total_neto'=>'required|numeric',
            'proveedor'=>'required|numeric',
            'bodega'=>'required|numeric',
        ]);

        $sql=compra_ingreso::find($request->id_compra);
        $sql->numero_documento=$request->num_doc;
        $sql->fecha_emision=$request->fecha_emision;
        $sql->fecha_vencimiento=$request->fecha_venc;
        $sql->detalle=$request->obs;
        $sql->proveedor_id=$request->proveedor;
        $sql->centro_costo_id=$request->costo;
        $sql->tipo_documento_id=$request->tipo_doc;
        $sql->mantenedor_bodegas_id=$request->bodega;
        $sql->total_documento=$request->total_neto;
        $sql->estado_id=1;
        $sql->save();

        return redirect()->route('/inventarios/compras');
    }
}
