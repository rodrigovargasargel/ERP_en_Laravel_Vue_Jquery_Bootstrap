<?php

namespace App\Http\Controllers;

use App\producto;
use App\Models\Receta;
use App\Models\RecetaEquipo;
use App\Models\OcCondicion;
use App\mantenedor_proveedor;
use App\mantenedor_bodega;

use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecetaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $productos = producto::with(['modelo', 'marca'])
        ->select('id', 'mantenedor_marca_id', 'mantenedor_modelo_id', 'codigo_barra', 'descripcion')
        ->orderBy('codigo_barra')->get();
        $data = [];
        foreach ($productos as $key => $value) {
            $data[] = ['id'=> $value->id, 'nombre'=> $value->codigo_barra." ".$value->descripcion];
        }
        return view('recetas.index',['equipos'=>$data]);
    }


    public function datatable()
    {
        $data = Receta::with('receta_equipos')->orderBy('nombre')->get();

        return DataTables::of($data)
            
            ->addColumn('creada', function ($cell) {
                return $cell->created_at;
            })
            ->addColumn('actualizada', function ($cell) {
                return $cell->updated_at;
            })
            ->addColumn('ocs', function ($oc) {
                return 1;
            })
            ->addColumn('equipos', function ($t) {
                return 1;
            })
            ->addColumn('opciones', function ($a)  {
                return '<a class="btn-sm fa fa-edit" onclick="modalFormulario('.$a->id.')" title="MODIFICAR"></a> | 
                <a class="btn-sm fa fa-cog" href="'.url('receta/generar_oc').'/'.$a->id.'" title="GENERAR OC"></a>';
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

        $request['usuarios_id'] = Auth::user()->id;
        $data = Receta::create($request->except(['_method','_token']));

        return response()->json([
            'data'=>$data->only('id')
        ], 200);
    }

    /**
     * Store a newly equipo resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_equipo(Request $request)
    {
        $request->validate([
            'equipo'=>'required',
            'cantidad'=>'required',
        ]);

        $request['productos_id'] = $request['equipo'];
        $data = RecetaEquipo::create($request->except(['_method','_token','equipo']));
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
        $data = Receta::find($id);
        $detalle = RecetaEquipo::where('recetas_id', $id)->where('activo', 1)->get();
        $data->detalle = $detalle;

        return response()->json([
            'data'=>$data->toArray()
        ], 200);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function generar_oc($id)
    {
        $p = mantenedor_proveedor::select('id', 'nombre')->orderBy('nombre','asc')->get();
        $c = OcCondicion::select('id', 'nombre')->orderBy('nombre','asc')->get();
        $b = mantenedor_bodega::select('id', 'nombre')->orderBy('nombre')->get();

        $data = Receta::find($id);
        $detalle = RecetaEquipo::with('productos')->where('recetas_id', $id)->where('activo', 1)->get();
        $data->detalle = $detalle;

        return view('recetas.generar_oc',['receta'=>$data,'proveedores'=>$p,'condiciones'=>$c,'bodegas'=>$b]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Receta $receta)
    {
        $request->validate([
            'nombre'=>'required',
        ]);

        $receta->fill($request->except(['_method','_token']))->save();

        return response()->json([
            'data'=>$receta->only('id')
        ], 200);
    }

    /**
     * Update the specified equipo resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update_equipo(Request $request, $id)
    {
        $request->validate([
            'equipo'=>'required',
            'cantidad'=>'required',
        ]);
        $receta_equipo = RecetaEquipo::find($id);
        $receta_equipo->productos_id = $request['equipo'];
        $receta_equipo->cantidad = $request['cantidad'];
        $receta_equipo->save();
        return response()->json([
            'data'=>$receta_equipo->only('id')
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
        $receta = Receta::find($id);
        if(isset($receta->id)){
            $receta->activo = 0;
            $receta->save();
            return response()->json([
                'data'=>$receta->only('id')
            ], 200);
        } else {
            return response()->json([
                'data'=>['id' => 0]
            ], 200);
        }
    }


    /**
     * Remove the specified equipo resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy_equipo( $id)
    {
        $receta_equipo = RecetaEquipo::find($id);
        if(isset($receta_equipo->id)){
            $receta_equipo->activo = 0;
            $receta_equipo->save();
            return response()->json([
                'data'=>$receta_equipo->only('id')
            ], 200);
        } else {
            return response()->json([
                'data'=>['id' => 0]
            ], 200);
        }
    }
}
