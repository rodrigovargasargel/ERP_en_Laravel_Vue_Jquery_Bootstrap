<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class RecetaEquipo extends Model
{
    //use SoftDeletes;

    protected $table = 'receta_equipos';

    protected $fillable = ['recetas_id','productos_id','cantidad','activo'];

    public $timestamps = false;
    //protected $hidden = ['created_at','deleted_at','updated_at'];

    public function recetas(){
        return $this->belongsTo(Receta::class, 'recetas_id');
    }

    public function productos(){
        return $this->belongsTo(\App\producto::class, 'productos_id');
    }

    public function oc_detalle(){
        return $this->hasMany(OcDetalle::class, 'receta_equipos_id');
    }


}