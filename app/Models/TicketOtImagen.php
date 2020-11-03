<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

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

    public static function getTipoImagen($tipo)
    {
        return static::tipoImagenLista()[$tipo];
    }

    public function ticket_ot() {
        return $this->belongsTo(TicketOt::class, 'ticket_ot_id', 'id');
    }

    public function usuarios() {
        return $this->belongsTo(\App\User::class, 'usuarios_id', 'id');
    }


}