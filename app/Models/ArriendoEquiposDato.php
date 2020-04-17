<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArriendoEquiposDato extends Model
{
    protected $table = 'arriendo_equipos_datos';
    public $timestamps = false;

    protected $fillable = ['Velocidad', 'Plan','IdServicio','planes_id','IdOrigen','IdProducto','TipoDestino'];

}