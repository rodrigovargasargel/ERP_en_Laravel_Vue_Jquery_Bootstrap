<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class compra_ingreso_detalle extends Model
{
    protected $table = 'compras_detalle';
    // public $timestamps = false;
    use SoftDeletes;

    public function compra(){
        return $this->belongsTo(compra_ingreso::class,'compras_ingresos_id');
    }
}
