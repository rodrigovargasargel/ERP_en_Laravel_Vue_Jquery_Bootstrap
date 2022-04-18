<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receta extends Model
{
    use SoftDeletes;

    protected $table = 'recetas';

    protected $fillable = ['nombre','observaciones','activo','usuarios_id'];
    protected $appends = ['en_ocs'];
    protected $hidden = ['created_at','deleted_at','updated_at'];

    public function receta_equipos(){
        return $this->hasMany(RecetaEquipo::class, 'recetas_id')->where('activo', 1);
    }

    public function usuarios(){
        return $this->belongsTo(User::class, 'usuarios_id','id');
    }

    public function getEnOcsAttribute(){
        $cant_ocs = \DB::select(\DB::raw('SELECT COUNT(DISTINCT(ordenes_compras_id)) AS cant FROM oc_detalle 
        WHERE receta_equipos_id IN (SELECT id FROM receta_equipos WHERE recetas_id = '.$this->id.')'));
        foreach ($cant_ocs as  $value) {
            return @$value->cant;
        }
    }
}