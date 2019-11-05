<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class mantenedor_bodega extends Model
{
    protected $table = 'mantenedor_bodegas';
    public $timestamps = false;
    protected $fillable=['nombre','personal_id'];
    use SoftDeletes;


    // metodo usado para las relaciones
    public function responsable()    {

        return $this->belongsTo(User::class,'personal_id', 'id');
    }
    public function compras(){
        return $this->hasMany(compra_ingreso::class,'mantenedor_bodegas_id');
    }

    public function existencias(){
        return $this->hasMany(existencia::class,'bodega_id');
    }


}
