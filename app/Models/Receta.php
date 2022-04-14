<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receta extends Model
{
    use SoftDeletes;

    protected $table = 'recetas';

    protected $fillable = ['nombre','observaciones','activo','usuarios_id'];

    protected $hidden = ['created_at','deleted_at','updated_at'];

    public function receta_equipos(){
        return $this->hasMany(RecetaEquipo::class, 'recetas_id')->where('activo', 1);
    }

    public function usuarios(){
        return $this->belongsTo(User::class, 'usuarios_id','id');
    }


}