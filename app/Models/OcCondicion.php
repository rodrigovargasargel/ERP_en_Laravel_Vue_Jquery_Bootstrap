<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OcCondicion extends Model
{
	use SoftDeletes;
    protected $table = 'oc_condiciones';

    protected $fillable = ['nombre', 'descripcion'];

    public function ordenes_compras() {
        return $this->hasMany(OrdenesCompra::class, 'oc_condiciones_id', 'id');
    }

 
}
