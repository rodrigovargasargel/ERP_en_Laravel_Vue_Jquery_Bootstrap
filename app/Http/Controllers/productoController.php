<?php

namespace App\Http\Controllers;

use App\mantenedor_marca;
use App\mantenedor_modelo_marca;
use App\mantenedor_proveedor;
use App\mantenedor_tipo_producto;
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
    public function nuevo(){
        $tipos=mantenedor_tipo_producto::all();
        $marcas=mantenedor_marca::all();
        $modelos=mantenedor_modelo_marca::all();
        $proveedores=mantenedor_proveedor::all();
        return view('mantenedores.productos.producto_nuevo',['tipos'=>$tipos,'marcas'=>$marcas,'modelos'=>$modelos,'proveedores'=>$proveedores]);
    }
    public function guardar(Request $request){
        $request->validate([
            'tipo_producto'=>'required',
            'marca'=>'required',
            'modelo'=>'required',
            'codigo_barra'=>'required|numeric',
            'proveedor'=>'required',
            'unico'=>'required',
        ]);

        $sql=new producto;

        $sql->mantenedor_tipo_producto_id=$request->tipo_producto;
        $sql->mantenedor_marca_id=$request->marca;
        $sql->mantenedor_modelo_id=$request->modelo;
        $sql->codigo_barra=$request->codigo_barra;
        $sql->unico=$request->unico;
        $sql->descripcion=$request->descripcion;
        $sql->mantenedor_proveedores_id=$request->proveedor;

        $sql->save();

        return redirect()->route('mantenedores/productos');

    }

    public function editar($id_){
        $consulta=producto::query()->where('id','=',$id_)->first();
        $tipos=mantenedor_tipo_producto::all();
        $marcas=mantenedor_marca::all();
        $modelos=mantenedor_modelo_marca::all();
        $proveedores=mantenedor_proveedor::all();
        return view('mantenedores.productos.producto_editar',['consulta'=>$consulta,'tipos'=>$tipos,'marcas'=>$marcas,'modelos'=>$modelos,'proveedores'=>$proveedores]);
    }

    public  function modificar(Request $request){
        $request->validate([
            'tipo_producto'=>'required',
            'marca'=>'required',
            'modelo'=>'required',
            'codigo_barra'=>'required|numeric',
            'proveedor'=>'required',
            'unico'=>'required',
        ]);

        $sql= producto::find($request->id_);

        $sql->mantenedor_tipo_producto_id=$request->tipo_producto;
        $sql->mantenedor_marca_id=$request->marca;
        $sql->mantenedor_modelo_id=$request->modelo;
        $sql->codigo_barra=$request->codigo_barra;
        $sql->unico=$request->unico;
        $sql->descripcion=$request->descripcion;
        $sql->mantenedor_proveedores_id=$request->proveedor;

        $sql->update();

        return redirect()->route('mantenedores/productos');
    }

    public function cargar_marcas_modelos($id_){
        $data=mantenedor_modelo_marca::where('id',$id_)->get();

        return response()
            ->json(["data"=>$data]);
    }
}
