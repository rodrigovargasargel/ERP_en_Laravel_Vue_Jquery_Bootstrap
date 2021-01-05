<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcComentario extends Model
{
	protected $table = 'oc_comentarios';
    public $timestamps = false;

    protected $fillable = ['comentario', 'usuarios_id', 'oc_solicitud_id', 'ordenes_compras_id', 'ip_origen'];

    public function usuario()
    {
        return $this->belongsTo(\App\User::class, 'usuarios_id')->with('area');
    }
}
