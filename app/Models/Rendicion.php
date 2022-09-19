<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rendicion extends Model
{
    use SoftDeletes;
    protected $table = 'rendiciones';

    protected $fillable = ['usuarios_id','monto_rendido','monto_recibido','fecha_rendicion',
                            'estado','vobo1','fecha_vobo1','vobo2','fecha_vobo2','fecha_pago',
                            'observaciones'];
    protected $hidden = ['created_at','deleted_at','updated_at'];

    public function usuarios() { // el usuario que hace la rendicion
        return $this->belongsTo(\App\User::class, 'usuarios_id', 'id');
    }

    public function usuario_aprueba1() {
        return $this->belongsTo(\App\User::class, 'vobo1', 'id');
    }

    public function usuario_aprueba2() {
        return $this->belongsTo(\App\User::class, 'vobo2', 'id');
    }

    public function rendicion_detalles() {
        return $this->hasMany(RendicionDetalle::class, 'rendiciones_id', 'id');
    }

}
