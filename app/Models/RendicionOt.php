<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendicionOt extends Model
{
    protected $table = 'rendicion_ots';
    public $timestamps = false;

    protected $fillable = ['rendiciones_id', 'rendicion_detalles_id', 'ticket_ot_id'];

    public function rendicion_detalles() {
        return $this->belongsTo(RendicionDetalle::class, 'rendicion_detalles_id', 'id');
    }

    public function rendiciones() {
        return $this->belongsTo(Rendicion::class, 'rendiciones_id', 'id');
    }

    public function ticket_ot() {
        return $this->belongsTo(TicketOt::class, 'ticket_ot_id', 'id');
    }


}
