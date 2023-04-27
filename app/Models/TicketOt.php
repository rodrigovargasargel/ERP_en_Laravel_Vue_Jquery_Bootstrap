<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketOt extends Model
{
    protected $table = 'ticket_ot';
    public $timestamps = true;
    public $comentario;

    protected $fillable = ['ticket_id', 'usuario_id', 'path', 'estado_id', 'descripcion', 'cobrable', 'valor', 'facturado', 'notificado', 'nro_documento','instruccion_especial'];

    public static function availableBadges()
    {
        try {
            return [
                1    => 'badge badge-primary',
                2    => 'badge badge-secondary',
                3    => 'badge badge-dark',
                4    => 'badge badge-light',
                5    => 'badge badge-light',
                6    => 'badge badge-danger',
                7    => 'badge badge-info',
                8    => 'badge badge-success'
            ];
        } catch (Exception $e) {
            return '';
        }
    }
    
    public function badgesName()
    {
        return static::getBadgesText($this->estado_id);
    }

    public static function getBadgesText($status)
    {
        return @static::availableBadges()[$status];
    }

    public function ticket_ot_detalle() {
        return $this->hasMany(TicketOtDetalle::class, 'ticket_ot_id', 'id');
    }

    public function ticket_ot_equipo() {
        return $this->hasMany(TicketOtEquipo::class, 'ticket_ot_id', 'id');
    }

    public function tickets() {
        return $this->belongsTo(Ticket::class, 'ticket_id', 'id');
    }

    public function usuarios() {
        return $this->belongsTo(\App\User::class, 'usuario_id', 'id');
    }


    public function ticket_estado() {
        return $this->belongsTo(TicketEstado::class, 'estado_id', 'id');
    }



    public function imagenes() {
        return $this->hasMany(TicketOtImagen::class, 'ticket_ot_id', 'id');
    }

    public function rendicion_ots() {
        return $this->hasMany(RendicionOt::class, 'ticket_ot_id', 'id');
    }

}
