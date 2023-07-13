<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB;
use DataTables;

use App\User;
use App\Models\MotivoCorreo;
use App\Mail\EmailDocumentosNuevos;
use Illuminate\Support\Facades\Mail;

use App\Models\Cliente;
use App\Models\documento_tercero_formapago;
use App\Models\documento_tercero_pago;
use App\variables_globales;
use App\Models\DocumentoSii;
use App\Models\DocumentoTerceros;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Auth;

class DocumentoTercerosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $fecha = date('d-m-Y');
        $data = DocumentoTerceros::query()->orderBy('recepcion_sii', 'desc')->get();
        $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        $forma_pago=documento_tercero_formapago::all();

        return view('documentos.index', ['fecha' => $fecha, 'data'=>$data, 'meses'=>$meses, 'forma_pago'=>$forma_pago]);
    }


    public function dataTerceros($estado='')
    {
        $data = DB::table('documento_terceros AS d3')->select('*')->get();
        $clientes = Cliente::select('id','rut','dv','nombre')->get();
        $doc_sii = DocumentoSii::get();

        return DataTables::of($data)
            ->editColumn('tipo_documento', function ($row) use ($doc_sii) {
                $find = $doc_sii->where('id', $row->tipo_documento)->first();
                return ' <span title="'.@$find->documento.'" >'.$row->tipo_documento.' '.@$find->nombre_corto.'</a>';
            })
            ->editColumn('client_code', function ($row) {
                return $row->client_code.' <a class="fa fa-eye verCliente" attr="'.$row->rut.'" 
                rut="'.$row->client_code.'" name="'.$row->client_activity.'" 
                title="VER DATOS DEL PROVEEDOR"></a>';
            })
            ->editColumn('monto_total', function ($row) {
                return $row->monto_total;
            })
            ->editColumn('considerar', function ($row) {
                return $row->considerar == 1 ? "SI" : "NO";
            })
            ->addColumn('status_color', function ($row) use ($doc_sii) {
                $find = $doc_sii->where('id', $row->tipo_documento)->first();
                $te_das_color = isset($find->color) ? $find->color: '';
                return $te_das_color;
            })
            ->addColumn('opciones', function ($a)  {
                $to_return = "";

                if (($a->urlPDF != "") && ($a->urlPDF != NULL)){
                    $to_return .= '<a class="btn-sm fa fa-file-pdf-o fa-lg" href="'.$a->urlPDF.'" target=”_blank”  title="VER DOCUMENTO PDF SII"></a>-';
                    if($a->pagado==1)
                         $to_return .= '
                        <label id="div_pago'.$a->id.'"> <a href="#" class="badge badge-warning open-Modal"  onclick="" data-toggle="modal" data-target="#myModal2"  data-id="1" title="Ver Pago" ><i class="fa fa-eye"> </i>Pagado</a></label>';
                        else
                    $to_return .= '
                        <label id="div_pago'.$a->id.'"> <a href="#" class="badge badge-primary open-Modal"  data-toggle="modal" data-target="#myModal"   monto="'.$a->monto_total.'" data-id="'.$a->id.'"   title="Ingresar Pago" ><i class="fa fa-dollar"> </i></a></label>';
                } else {
                    $to_return .= '<a class="btn-sm fa fa-close fa-lg" href="#"  title="NO TIENE PDF"></a>';
                   // $to_return .= '<a class="btn-sm fa fa-file-pdf-o fa-lg" href="'.url('docs3/get_docs_pdf_bsale', $a->id_bsale).'" target=”_blank”  title="TRAER PDF DESDE SII"></a>';
                }
                return $to_return;
            })
            ->rawColumns(['client_code','tipo_documento','opciones'])->make(true);
    }

    private function enviar_correo_docs_nuevos(){
        $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', 'docs-terceros')->first();

        if ( isset($emilios->correo_usuarios)){  //&& $enviar_email 
            $documentos = DocumentoTerceros::where('correo_enviado', 0)->get();
            if($documentos->count() > 0) {
                $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();

                $cc = 'teledatadte@teledata.cl';

                $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
                Mail::to($usuarios)->cc($cc)->send(new EmailDocumentosNuevos($documentos,1));
                if (Mail::failures()) {
                    return "error";
                } else {
                    foreach ($documentos as $value) {
                        $value->correo_enviado = 1;
                        $value->save();
                    }
                    return $documentos->count();
                }
            } else {
                return 0;
            }
        }
    }

    public function get_docs3_dia(){
        $year = date("Y");;
        $mes = date("m");;

        $respuesta = $this->consulta_docs3_bsale($year, $mes);

        if (isset($respuesta["count"])) {
            $cant = $respuesta["count"];
            $offset = 0;
        }

        if (isset($respuesta["items"])) {
            foreach ($respuesta["items"] as $value) {
                if (isset($value["id"])) {
                    $doc = DocumentoTerceros::where('id_bsale',$value["id"])->first();
                    if( $value["id"] == 6898 ) dd($value);

                    if (isset($doc->id)) {
                        // ya existe ... se actualiza
                        $doc->tipo_documento = $value["codeSii"];
                        $doc->nro_documento = $value["number"];
                        $doc->fecha_emision = @date('Y-m-d', $value["emissionDate"]);
                        $doc->recepcion_sii = @date('Y-m-d', $value["siiReceptionDate"]);
                        $doc->rut = $value["clientCode"];
                        $doc->client_code = $value["clientCode"];
                        $doc->client_activity = $value["clientActivity"];
                        $doc->year = $value["year"];
                        $doc->mes = $value["month"];
                        $doc->monto_total = $value["totalAmount"];
                        $doc->considerar = $value["include"];
                        $doc->sii_status = @implode(",", $value["siiStatus"]);
                        $doc->urlPDF = @$value["urlPdf"];
                        $doc->save();
                    } else {
                        $doc = new DocumentoTerceros;
                        $doc->id_bsale = $value["id"];
                        $doc->tipo_documento = $value["codeSii"];
                        $doc->nro_documento = $value["number"];
                        $doc->fecha_emision = @date('Y-m-d', $value["emissionDate"]);
                        $doc->recepcion_sii = @date('Y-m-d', $value["siiReceptionDate"]);
                        $doc->rut = $value["clientCode"];
                        $doc->client_code = $value["clientCode"];
                        $doc->client_activity = $value["clientActivity"];
                        $doc->year = $value["year"];
                        $doc->mes = $value["month"];
                        $doc->monto_neto = $value["netAmount"];
                        $doc->monto_iva = $value["ivaAmount"];
                        $doc->monto_total = $value["totalAmount"];
                        $doc->considerar = $value["include"];
                        $doc->sii_status = @implode(",", $value["siiStatus"]);
                        $doc->urlPDF = @$value["urlPdf"];
                        $doc->save();
                    }
                }
            }
        }

        $this->enviar_correo_docs_nuevos();
        return response()->json([
            'data'=>"OK"
        ], 200);
    }

    public function get_docs3_bsale($year, $mes){
        $year = (int)$year;
        $mes = (int)$mes;

        $respuesta = $this->consulta_docs3_bsale($year, $mes);

        if (isset($respuesta["count"])) {
            $cant = $respuesta["count"];
            $offset = 0;
        }

        while ($cant > $offset) {
            if (isset($respuesta["items"])) {
                foreach ($respuesta["items"] as $value) {
                    if (isset($value["id"])) {
                        $doc = DocumentoTerceros::where('id_bsale',$value["id"])->first();
                        if( $value["id"] == 6898 ) dd($value);

                        if (isset($doc->id)) {
                            // ya existe ... se actualiza
                            $doc->tipo_documento = $value["codeSii"];
                            $doc->nro_documento = $value["number"];
                            $doc->fecha_emision = @date('Y-m-d', $value["emissionDate"]);
                            $doc->recepcion_sii = @date('Y-m-d', $value["siiReceptionDate"]);
                            $doc->rut = $value["clientCode"];
                            $doc->client_code = $value["clientCode"];
                            $doc->client_activity = $value["clientActivity"];
                            $doc->year = $value["year"];
                            $doc->mes = $value["month"];
                            $doc->monto_total = $value["totalAmount"];
                            $doc->considerar = $value["include"];
                            $doc->sii_status = @implode(",", $value["siiStatus"]);
                            $doc->urlPDF = @$value["urlPdf"];
                            $doc->save();
                        } else {
                            $doc = new DocumentoTerceros;
                            $doc->id_bsale = $value["id"];
                            $doc->tipo_documento = $value["codeSii"];
                            $doc->nro_documento = $value["number"];
                            $doc->fecha_emision = @date('Y-m-d', $value["emissionDate"]);
                            $doc->recepcion_sii = @date('Y-m-d', $value["siiReceptionDate"]);
                            $doc->rut = $value["clientCode"];
                            $doc->client_code = $value["clientCode"];
                            $doc->client_activity = $value["clientActivity"];
                            $doc->year = $value["year"];
                            $doc->mes = $value["month"];
                            $doc->monto_neto = $value["netAmount"];
                            $doc->monto_iva = $value["ivaAmount"];
                            $doc->monto_total = $value["totalAmount"];
                            $doc->considerar = $value["include"];
                            $doc->sii_status = @implode(",", $value["siiStatus"]);
                            $doc->urlPDF = @$value["urlPdf"];
                            $doc->save();
                        }
                    }
                }
            }
            $offset += 50;
            if (isset($respuesta["next"])) {
                $respuesta = $this->consulta_docs3_bsale($year, $mes, $offset);
            }
        }
        $this->enviar_correo_docs_nuevos();
        return response()->json([
            'data'=>"OK"
        ], 200);
    }


    public function consulta_docs3_bsale($year, $mes, $offset = 0){

        $variables_globales = variables_globales::query()->get();
        $access_token = $variables_globales[0]['token_produccion'];
        // $access_token = $variables_globales[0]['token_prueba'];

        $url = 'https://api.bsale.cl/v1/third_party_documents.json?year='.$year.'&month='.$mes.'&limit=50';

        if ($offset !== 0) {
            $url = 'https://api.bsale.cl/v1/third_party_documents.json?year='.
                    $year.'&month='.$mes.'&limit=50&offset='.$offset;
        }

        // Inicia cURL
        $session = curl_init($url);

        // Indica a cURL que retorne data
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // Configura cabeceras
        $headers = array(
            'access_token: ' . $access_token,
            'Accept: application/json',
            'Content-Type: application/json'
        );
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // Ejecuta cURL
        $response = curl_exec($session);

        // Cierra la sesión cURL
        curl_close($session);

        //Esto es para poder visualizar lo que se está retornando
        $respuesta = json_decode($response, true);
        return $respuesta;
    }


    public function get_docs_pdf_bsale($id){

        $variables_globales = variables_globales::query()->get();
        // $access_token = $variables_globales[0]['token_produccion'];
        $access_token = $variables_globales[0]['token_prueba'];

        $url='https://api.bsale.cl/v1/documents/'.(int)$id.'.json';
        $headers = array(
            'access_token: ' . $access_token,
            'Accept: application/json',
            'Content-Type: application/json'
        );

        // Inicia cURL
        $session = curl_init($url);

        // Indica a cURL que retorne data
        curl_setopt($session, CURLOPT_RETURNTRANSFER, true);

        // Configura cabeceras
        curl_setopt($session, CURLOPT_HTTPHEADER, $headers);

        // Ejecuta cURL
        $response = curl_exec($session);

        // Cierra la sesión cURL
        curl_close($session);

        //Esto es sólo para poder visualizar lo que se está retornando
        $guiaBsale = json_decode($response, true);
        if (isset($guiaBsale["urlPdf"])) {
            $guide = GuiasDespacho::where('id_guide_bsale', $id)->first();
            if (isset($guide->id)) {
                $guide->urlPDF = $guiaBsale["urlPdf"];
                $guide->save();
            }
            return redirect($guiaBsale["urlPdf"]);
        } else {
            return "No se encontró documento solicitado o no se pudo cargar";
        }
    }

    public function get_client_data($id, $tipo = 0){  /// tipo es para diferenciar la respuesta del front  a la del controller
        $data = DB::table('documento_terceros AS d3')->where('rut', $id)->get();

        if ($tipo == 0) {
            return $cliente->first();
        } else {
            $doc_sii = DocumentoSii::get();
            return DataTables::of($data)
                ->editColumn('tipo_documento', function ($row) use ($doc_sii) {
                    $find = $doc_sii->where('id', $row->tipo_documento)->first();
                    return ' <span title="'.@$find->documento.'" >'.$row->tipo_documento.' '.@$find->nombre_corto.'</a>';
                })->editColumn('monto_neto', function ($row) {
                    return @number_format($row->monto_neto,0,',','.');
                })->editColumn('monto_iva', function ($row) {
                    return @number_format($row->monto_iva,0,',','.');
                })->editColumn('monto_total', function ($row) {
                    return $row->monto_total;
                })
            ->rawColumns(['tipo_documento'])->make(true);
        }
    }

    public function get_client_data2($id){  /// tipo es para diferenciar la respuesta del front  a la del controller
        $data = DB::table('personaempresa AS p')->selectRaw('CONCAT(rut, "-", dv) AS rutdv, p.*, c.nombre AS ciudad_nombre')
                                ->leftJoin('ciudades AS c','p.ciudad','=','c.id')
                                ->where('p.rut', $id)
                                ->get();

        return response()->json([
            'data'=>$data
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }


    /**
     * Store a newly guide.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'rut'=>'required',
            'fecha'=>'required',
            'tipo_guia'=>'required',
        ]);

        $request['usuarios_id'] = Auth::user()->id;
        $data = GuiasDespacho::create($request->except(['_method','_token']));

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

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rut'=>'required',
            'fecha'=>'required',
            'tipo_guia'=>'required',
        ]);
        $gd = GuiasDespacho::find($id);
        $gd->usuarios_id = Auth::user()->id;
        if ($gd->rut != $request['rut']) $gd->rut = $request['rut'];
        if ($gd->fecha != $request['fecha']) $gd->fecha = $request['fecha'];
        if ($gd->tipo_guia != $request['tipo_guia']) $gd->tipo_guia = $request['tipo_guia'];
        if ($gd->destinatario != $request['destinatario']) $gd->destinatario = $request['destinatario'];
        if ($gd->comuna_destino != $request['comuna_destino']) $gd->comuna_destino = $request['comuna_destino'];
        if ($gd->direccion_destino != $request['direccion_destino']) $gd->direccion_destino = $request['direccion_destino'];
        $gd->save();

        return response()->json([
            'data'=>$gd->only('id')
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
    public function guardar_pago($id, $monto, $fecha, $fpago)
    {

        //dd("holaaa ".$id, $monto, $fecha, $fpago);
        $hoy = date('Y-m-d H:i:s');    
        $sql=new documento_tercero_pago;
        $sql->documento_id=$id;
        $sql->usuario_id=Auth::user()->id;
        $sql->monto=$monto;
        $sql->forma_pago=$fpago;
        $sql->created_at=$hoy;
        $sql->updated_at=$hoy;
        if($sql->save())
        {


        $documento= DocumentoTerceros::find($id);
        $documento->pagado=1;
        $documento->save();

        return response()->json([
            'data'=>$id, 'success'=>true
        ], 200);


        }
        else{
             return response()->json([
            'data'=>0, 'success'=>false
        ], 200);

        }



    }
        


}
