<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class TicketOtImagen extends Model
{
	protected $table = 'ticket_ot_imagenes';
    public $timestamps = true;
    protected $fillable = ['ticket_ot_id', 'tipo_imagen', 'usuarios_id', 'path', 'extension', 'nombre', 'observaciones'];

	const ANTENA     			= 1;
    const CABLEADO   			= 2;
    const INGRESO_CABLEADO 		= 3;
    const ROUTER   				= 4;
    const VOLTAJE  				= 5;
    const OT_ESCRITA  			= 6;
    //const OT_ESCRITA    		= 7;

    public static function tipoImagenLista()
    {
        return [
            static::ANTENA => 'Ubicación Antena',
            static::CABLEADO => 'Cableado Estructurado',
            static::INGRESO_CABLEADO => 'Ingreso Cableado',
            static::ROUTER => 'Ubicación Router',
            static::VOLTAJE => 'Medición Voltaje',
            static::OT_ESCRITA => 'OT Escrita',
        ];
    }

    public static function tipoImagenLista2()
    {
        return collect([
            [ 'id' => 1, 'tipo' => "Ubicación Antena", 'nombre' => "Ubicación Antena", 'status' => "OK" ],
            [ 'id' => 2, 'tipo' => "Cableado Estructurado", 'nombre' => "Desde Antena", 'status' => "OK" ],
            [ 'id' => 3, 'tipo' => "Cableado Estructurado", 'nombre' => "Ingreso Cable", 'status' => "OK" ],
            [ 'id' => 4, 'tipo' => "Ubicación Router", 'nombre' => "Cerca", 'status' => "OK" ],
            [ 'id' => 5, 'tipo' => "Medición Voltaje", 'nombre' => "Fase", 'status' => "OK" ],
            [ 'id' => 6, 'tipo' => "OT Firmada", 'nombre' => "OT Firmada por técnico y cliente con Nombre y Rut", 'status' => "OK" ],
            [ 'id' => 7, 'tipo' => "Ubicación Antena", 'nombre' => "Vista Enlace", 'status' => "OK" ],
            [ 'id' => 8, 'tipo' => "Cableado Estructurado", 'nombre' => "Interior", 'status' => "OK" ],
            [ 'id' => 9, 'tipo' => "Ubicación Router", 'nombre' => "Lejos", 'status' => "OK" ],
            [ 'id' => 10, 'tipo' => "Medición de Voltaje", 'nombre' => "Neutro", 'status' => "OK" ],
            [ 'id' => 11, 'tipo' => "Medición de Voltaje", 'nombre' => "Tierra", 'status' => "OK" ],
            [ 'id' => 12, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Obstrucción", 'status' => "OK" ],
            [ 'id' => 13, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado de Antena en VT", 'status' => "OK" ],
            [ 'id' => 14, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Router en VT", 'status' => "OK" ],
            [ 'id' => 15, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Cable Exterior VT", 'status' => "OK" ],
            [ 'id' => 16, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Cable Interior VT", 'status' => "OK" ],
            [ 'id' => 17, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Estación Teledata 01", 'status' => "OK" ],
            [ 'id' => 18, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Estación Teledata 02", 'status' => "OK" ],
            [ 'id' => 19, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Torre 01", 'status' => "OK" ],
            [ 'id' => 20, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Torre 02", 'status' => "OK" ],
            [ 'id' => 21, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Vientos 01", 'status' => "OK" ],
            [ 'id' => 22, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Vientos 02", 'status' => "OK" ],
            [ 'id' => 23, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Estado Vientos 03", 'status' => "OK" ],
            [ 'id' => 24, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Otras 01", 'status' => "OK" ],
            [ 'id' => 25, 'tipo' => "Otras Fotos (para visitas a las estaciones teledata)", 'nombre' => "Otras 02", 'status' => "OK" ],

        ]);

    }
    public static function getTipoImagen($tipo)
    {
        //return static::tipoImagenLista()[$tipo];
        return static::tipoImagenLista2()->where('id', $tipo)->first();
    }

    public function ticket_ot() {
        return $this->belongsTo(TicketOt::class, 'ticket_ot_id', 'id');
    }

    public function usuarios() {
        return $this->belongsTo(\App\User::class, 'usuarios_id', 'id');
    }

}