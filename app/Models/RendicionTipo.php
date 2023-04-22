<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendicionTipo extends Model
{
    protected $table = 'rendicion_tipos';
    public $timestamps = false;

    protected $fillable = ['tipo', 'descripcion', 'activo'];

    public function rendicion_detalles() {
        return $this->hasMany(RendicionDetalle::class, 'rendicion_tipos_id', 'id');
    }


}
