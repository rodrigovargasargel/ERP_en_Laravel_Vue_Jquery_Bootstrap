<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    protected $table = 'planes';
    
    protected $fillable = ['nombre', 'velocidad_subida', 'velocidad_bajada', 'valor_referencia', 'tipo_moneda'];
    
    use SoftDeletes;


    /*public function responsable()    {

        return $this->belongsTo(User::class,'personal_id', 'id');
    }
    public function compras(){
        return $this->hasMany(compra_ingreso::class,'mantenedor_bodegas_id');
    }
    */
}