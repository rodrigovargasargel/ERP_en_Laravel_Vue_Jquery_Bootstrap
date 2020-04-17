<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicioInternet extends Model
{
    protected $table = 'servicio_internet';
    protected $primaryKey = 'IdServInternet';
    public $timestamps = false;

    protected $fillable = ['Velocidad', 'Plan','IdServicio','planes_id','IdOrigen','IdProducto','TipoDestino'];

}