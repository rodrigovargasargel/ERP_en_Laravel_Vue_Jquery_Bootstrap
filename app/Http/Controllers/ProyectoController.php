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
        $data = Proyecto::with('ordenes_compras')->orderBy('nombre')->get();

        return DataTables::of($data)
            ->addColumn('bodega', function ($row) {
                return @$row->mantenedor_bodegas->nombre ;
            })
            ->addColumn('ordenes', function ($row)  {
                $lista_ocs = '';
                foreach ($row->ordenes_compras as $fila) {
                    $lista_ocs .= '<a class="btn-sm fa fa-file" href="'.url('/ocs').'/'.$fila->id.'" title="Ver OC '.$fila->id.'"></a>';
                }

                return $lista_ocs;
            })
            ->addColumn('opciones', function ($row)  {
                return '<a class="btn-sm fa fa-edit" onclick="modalFormulario('.$row->id.')" title="MODIFICAR"></a>';
            })

            ->rawColumns(['opciones', 'ordenes'])->make(true);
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
            'data'=>$data->only('id')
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
