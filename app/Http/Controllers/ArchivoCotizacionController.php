<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArchivoCotizacion;
use App\Models\Contacto_Factibilidad;

use App\Mail\CorreoCotizacion;

use Storage;
use Mail;

class ArchivoCotizacionController extends Controller
{
    public function upload(Request $request){

        try {
            //dd($request->all());
            $enviar_correo = $request->enviar_correo == 'true'? 1 : 0; // 1 = si, 0 = no
            $cf_id = $request->contacto_factibilidad_id;
            $contacto_factibilidad = Contacto_Factibilidad::find($cf_id);
            $files = array();
            foreach ($request->archivos as $key => $archivo) {
                $nombre = uniqid() . '.' . $archivo->extension();
                //$path = $archivo->storeAs('cotizaciones');
                $path = $archivo->storeAs(
                    'cotizaciones',
                    $nombre,
                    'public'
                );

                $archivo = ArchivoCotizacion::create([
                    'nombre' => $nombre,
                    'enviado_por_correo' => $enviar_correo,
                    'contacto_factibilidades_id' => $cf_id
                ]);

                $files[] = $nombre;
                //dd($path,$archivos);
                /* $path = Storage::putFileAs(
                    'cotizaciones', $archivo, 'cotizaciones'
                ); */
                //Storage::disk('cotizaciones')->put($nombre, $archivo);
                //$archivo->storePubliclyAs('public', $nombre);
                //dd($nombre);
            }

            $actualizado = Contacto_Factibilidad::with(['estado','plan','torre','tipo_cliente','comentario_factibilidad','preventa_factibilidad','estado_contrato','estado_2','archivos_cotizaciones'])->find($cf_id);


            if($enviar_correo == 1){
                //Enviar Correo Cliente
                $copia = [['email'=>'factibilidades@teledata.cl','name'=>'Teledata ERP']];
                $correo = Mail::to($contacto_factibilidad->email)->cc($copia)->send(new CorreoCotizacion($contacto_factibilidad,$files));
                if(count(Mail::failures()) == 0){
                    $contacto_factibilidad->comentarios_factibilidades_id = 2;
                    $contacto_factibilidad->save();
                }else{
                    return response()->json([
                        'success' => true,
                        'message' => 'Archivos Cargados Correctamente, pero el correo no pudo ser enviado',
                        'data' => $actualizado
                    ], 200);
                }
                //dd($correo);
            }

            return response()->json([
                'success' => true,
                'message' => 'Archivos Cargados Correctamente',
                'data' => $actualizado
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            l], 500);
        }
        
    }

    public function eliminar($id){
        $archivo = ArchivoCotizacion::find($id);
        $archivo->eliminado = 1;
        $archivo->save();

        $cf_id = $archivo->contacto_factibilidades_id;

        $actualizado = Contacto_Factibilidad::with(['estado','plan','torre','tipo_cliente','comentario_factibilidad','preventa_factibilidad','estado_contrato','estado_2','archivos_cotizaciones'])->find($cf_id);

        return response()->json([
            'success' => true,
            'message' => 'Archivo Eliminado',
            'data' => $actualizado
        ], 200);
    }
}
