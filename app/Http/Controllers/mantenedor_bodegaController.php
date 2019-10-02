<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\mantenedor_bodega;

class mantenedor_bodegaController extends Controller
{
    public function  show(){
        $consulta=mantenedor_bodega::query()->get();
        return view('mantenedores.bodegas',['consulta'=>$consulta]);
    }

    public function  nuevo(){
        //$consulta=mantenedor_bodega::query()->get();
        return view('mantenedores.bodegas_nuevo');
    }
    public function  guardar(Request $request){
        $request->validate([
            'nombre'=>'required',
            'direccion'=>'required',
            'telefono'=>'required|numeric',
            'personal_id'=>'numeric',
            'correo'=>'required|email',
            'principal'=>'required|numeric',
        ]);

        $sql= new mantenedor_bodega;
        $sql->nombre=$request->nombre;
        $sql->direccion=$request->direccion;
        $sql->telefono=$request->telefono;
        $sql->personal_id=$request->personal_id;
        $sql->correo=$request->correo;
        $sql->principal=$request->principal;
        $sql->save();

        return redirect()->route('mantenedores/bodegas');
    }

    public function  editar ($id_bodega){
        $consulta=mantenedor_bodega::query()->where('id','=',$id_bodega)->get();
        //dd($consulta);
        return view('mantenedores.bodegas_editar',['consulta'=>$consulta]);

    }

    public function modificar(Request $request){
        $id_bodega=$request->id;

        $request->validate([
            'nombre'=>'required',
            'direccion'=>'required',
            'telefono'=>'required|numeric',
            'personal_id'=>'numeric',
            'correo'=>'required|email',
            'principal'=>'required|numeric',
        ]);

        $sql=mantenedor_bodega::find($id_bodega);
        $sql->nombre=$request->nombre;
        $sql->direccion=$request->direccion;
        $sql->telefono=$request->telefono;
        $sql->personal_id=$request->personal_id;
        $sql->correo=$request->correo;
        $sql->principal=$request->principal;
        $sql->save();

        return redirect()->route('mantenedores/bodegas');

    }

    public function  eliminar($id_bodega){
        //dd($id_bodega);
        $sql=mantenedor_bodega::find($id_bodega);
        $sql->delete();
        return redirect()->route('mantenedores/bodegas');
    }
}
