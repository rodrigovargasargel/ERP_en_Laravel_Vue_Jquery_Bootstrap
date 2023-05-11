<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendicionDetalle extends Model
{
    protected $table = 'rendicion_detalles';
    public $timestamps = false;

    protected $fillable = ['rendiciones_id', 'rendicion_tipos_id', 'proyectos_id', 'comprobante',
                            'tipo_comprob', 'descripcion', 'fecha', 'valor', 'archivo', 'revisado'];

    public function rendicion_tipos() {
        return $this->belongsTo(RendicionTipo::class, 'rendicion_tipos_id', 'id');
    }

    public function rendiciones() {
        return $this->belongsTo(Rendicion::class, 'rendiciones_id', 'id');
    }

    public function rendicion_ots() {
        return $this->hasMany(RendicionOt::class, 'rendicion_detalles_id', 'id');
    }

    public function proyectos() {
        return $this->belongsTo(Proyecto::class, 'proyectos_id', 'id');
    }

}
