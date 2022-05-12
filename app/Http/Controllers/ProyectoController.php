<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\mantenedor_bodega;
use App\Models\Proyecto;

use DataTables;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$data = Proyecto::all();
        $bodegas = mantenedor_bodega::all();
        return view('proyectos.index',['bodegas'=>$bodegas]);
    }

    public function datatable()
    {
        $data = Proyecto::orderBy('nombre')->get();

        return DataTables::of($data)
            ->addColumn('bodega', function ($t) {
                return @$t->mantenedor_bodegas->nombre ;
            })
            ->addColumn('opciones', function ($a)  {
                return '<a class="btn-sm fa fa-edit" onclick="modalFormulario('.$a->id.')" title="MODIFICAR"></a>';
            })
            ->rawColumns(['opciones'])->make(true);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required',
        ]);

        $request['mantenedor_bodegas_id'] = @$request['bodega'];
        $data = Proyecto::create($request->except(['_method','_token','bodega']));

        return response()->json([
            'data'=>$data->only('id')->toArray()
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Proyecto::find($id);
        $data->bodega = @$data->mantenedor_bodegas_id;

        return response()->json([
            'data'=>$data->toArray()
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'nombre'=>'required',
        ]);

        $request['mantenedor_bodegas_id'] = @$request['bodega'];
        $proyecto->fill($request->except(['_method','_token','bodega']))->save();

        return response()->json([
            'data'=>$proyecto->only('id')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
