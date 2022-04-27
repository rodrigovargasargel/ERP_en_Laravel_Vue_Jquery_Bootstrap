<?php

namespace App\Http\Controllers;

use App\mantenedor_bodega;
use App\mantenedor_proveedor;
use App\Models\OcAuditoria;
use App\Models\OcComentario;
use App\Models\OcDetalle;
use App\Models\OcCondicion;
use App\Models\OrdenesCompra;
use App\producto;
use App\Models\Receta;
use App\Models\RecetaEquipo;
use App\Models\Proyecto;

use DB;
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
            ->addColumn('ocs', function ($cell) {
                if ($cell->en_ocs > 0 ) {
                    return @$cell->en_ocs.' <a class="btn-sm fa fa-eye ver-ordenes" href="#" data-receta="'.$cell->id.'" title="VER OCs"></a>';
                }
                return 0;
            })
            ->addColumn('equipos', function ($cell) {
                if($cell->receta_equipos){
                    return @$cell->receta_equipos->count().' <a class="btn-sm fa fa-eye ver-equipos" href="#" data-receta="'.$cell->id.'" title="VER EQUIPOS"></a>';
                } else {
                    return 0;
                }
            })
            ->addColumn('opciones', function ($a)  {
                return '<a class="btn-sm fa fa-edit" onclick="modalFormulario('.$a->id.')" title="MODIFICAR"></a> | 
                <a class="btn-sm fa fa-cog" href="'.url('receta/generar_oc').'/'.$a->id.'" title="GENERAR OC"></a>';
            })
            ->rawColumns(['opciones','ocs','equipos'])->make(true);
    }


    // para el retorno de las ocs relacionadas a una receta
    public function receta_ocs($id)
    {
        $ocs = OrdenesCompra::select('id', 'fecha_oc', 'estado_oc','mantenedor_proveedores_id', 'observaciones')
        ->whereRaw('ordenes_compras.id IN (SELECT ordenes_compras_id FROM oc_detalle join receta_equipos ON ((oc_detalle.receta_equipos_id = receta_equipos.id) AND receta_equipos.recetas_id = '.$id.'))')
        ->orderByDesc('fecha_oc')->get();

        return DataTables::of($ocs)
                ->editColumn('estado_oc', function ($fila) {
                    return @$fila->statusName();
                })
                ->editColumn('mantenedor_proveedores_id', function ($fila) {
                    return @$fila->proveedores->nombre ;
                })
                ->addColumn('opciones', function ($fila)  {
                    if ($fila->estado_oc > 3) {
                        return '<a class="btn-sm fa fa-eye" href="'.url('/ocs').'/'.$fila->id.'" title="VER OC"></a>';
                    } else {
                        return '<a class="btn-sm fa fa-edit" href="'.url('/ocs').'/'.$fila->id.'/edit" title="EDITAR OC"></a>';
                    }
                })
                ->rawColumns(['opciones'])->make(true);
    }


    // para el retorno de los equipos relacionados a una receta
    public function receta_equipos($id)
    {
        $equipos = RecetaEquipo::select('id', 'productos_id', 'cantidad')->where('recetas_id', $id)->get();
        return DataTables::of($equipos)
                    ->editColumn('productos_id', function ($t) {
                        return @$t->productos->full_name;
                })->make(true);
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
     * Store a newly equipo resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function grabar_oc_receta(Request $request)
    {
        $inputs = $request->all();
        $proyecto = null;
        if (isset($inputs['proyecto'])) {
            $proyecto = $inputs['proyecto'];
        }
        //dd($inputs);
        $msge="";
        $data = [];
        foreach ($inputs['listado'] as $value) {
            try{
                DB::beginTransaction();
                $new_oc = OrdenesCompra::create([ 'empresa' => 1,
                                            'fecha_oc' => date('Y-m-d H:i:s'),
                                            'usuarios_crea' => @Auth::user()->id,
                                            'mantenedor_proveedores_id' => $value['proveedor'],
                                            'oc_condiciones_id' => 1 ,//@$value['condiciones'],
                                            'estado_oc' => 1,
                                            'proyectos_id' => $proyecto,
                                            'observaciones' => ' ' ]);

                OcComentario::create([  'usuarios_id' => @Auth::user()->id,
                                        'comentario' => "Orden creada desde receta ",
                                        'ordenes_compras_id' => $new_oc->id,
                                        'ip_origen' => @$_SERVER['REMOTE_ADDR'] ]);

                OcAuditoria::create([   'usuarios_id' => @Auth::user()->id,
                                        'ordenes_compras_id' => $new_oc->id,
                                        'evento' => "Crear",
                                        'observaciones' => "Se crea OC Nro. ".$new_oc->id." (desde receta)",
                                        'ip_origen' => @$_SERVER['REMOTE_ADDR'] ]);

                foreach ($value['equipos'] as $receta) {

                    $receta_equipo = RecetaEquipo::find($receta['equipo']);
                    if (isset($receta_equipo->id)){
                        $oc_detalle = OcDetalle::where('productos_id', $receta_equipo->productos_id)->orderByDesc('created_at')->first();
                        $precio = 0;
                        $desc_porc = 0;
                        $desc_valor = 0;
                        $total = 0;
                        if (isset($oc_detalle->id)){
                            $precio = $oc_detalle->precio_unit;
                            $desc_porc = $oc_detalle->desc_porc;
                            $desc_valor = $oc_detalle->desc_valor;
                            $total = ($receta_equipo->cantidad * $oc_detalle->precio_unit) - $oc_detalle->desc_valor;
                        }
                        $eq = OcDetalle::create([   'productos_id' => $receta_equipo->productos_id,
                                'producto_nombre' => @$receta_equipo->nombre,
                                'cantidad' => $receta_equipo->cantidad,
                                'precio_unit' => $precio,
                                'descuento_porc' => $desc_porc,
                                'descuento_valor' => $desc_valor,
                                'total' => $total,
                                'ordenes_compras_id' => $new_oc->id ]);
                    }
                    
                }
                DB::commit();
                $data[] = ["oc"=>$new_oc->id, "rut"=>@$new_oc->proveedores->rut."-".@$new_oc->proveedores->dv, "proveedor"=>@$new_oc->proveedores->nombre ];

            }catch(Exception $ex){
                DB::rollBack();
            }
        }

        return response()->json([
            'data'=>$data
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
        $p = mantenedor_proveedor::select('id', 'rut', 'dv', 'nombre')->orderBy('nombre','asc')->get();
        $c = OcCondicion::select('id', 'nombre')->orderBy('nombre','asc')->get();
        $b = mantenedor_bodega::select('id', 'nombre')->orderBy('nombre')->get();
        $proyectos = Proyecto::select('id', 'nombre')->get();
        $data = Receta::find($id);
        $detalle = RecetaEquipo::with('productos')->where('recetas_id', $id)->where('activo', 1)->get();
        $data->detalle = $detalle;

        return view('recetas.generar_oc',['receta'=>$data,'proyectos'=>$proyectos,'proveedores'=>$p,'condiciones'=>$c,'bodegas'=>$b]);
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
