<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proyecto extends Model
{
    use SoftDeletes;

    protected $table = 'proyectos';

    protected $fillable = ['nombre','latitud','longitud','mantenedor_bodegas_id','bodega'];
    protected $hidden = ['created_at','deleted_at','updated_at'];

    public function mantenedor_bodegas(){
        return $this->belongsTo(\App\mantenedor_bodega::class, 'mantenedor_bodegas_id');
    }

    public function ordenes_compras(){
        return $this->hasMany(OrdenesCompra::class, 'proyectos_id');
    }


}