<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuiasDetalle extends Model
{
    protected $table = 'guias_detalle';
    public $timestamps = true;

    protected $fillable = ['guias_despacho_id', 'productos_id', 'cantidad', 
                            'observaciones', 'valor'];

    public function guias_despacho() {
        return $this->belongsTo(TicketOt::class, 'guias_despacho_id', 'id');
    }

    public function ticket_ot_detalle() {
        return $this->hasMany(GuiasDetalle::class, 'guias_detalle_id', 'id');
    }

    public function productos() {
        return $this->belongsTo(\App\producto::class, 'productos_id', 'id');
    }

}
