<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class mantenedor_site extends Model
{
    protected $table = 'mantenedor_site';
    public $timestamps = false;
    use SoftDeletes;

    // metodo usado para las relaciones
    public function responsable()
    {

        //return $this->belongsTo('App\User', 'foreign_key', 'other_key');
        return $this->belongsTo(User::class,'personal_id', 'id');

    }

    public function contacto_factibilidades()
    {
        return $this->hasMany(App\Models\Contacto_Factibilidad::class, 'mantenedor_site_id', 'id');
    }
}

