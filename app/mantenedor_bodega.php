<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class mantenedor_bodega extends Model
{
    protected $table = 'mantenedor_bodegas';
    public $timestamps = false;


    public function responsable()
    {

        //return $this->belongsTo('App\User', 'foreign_key', 'other_key');
        return $this->belongsTo(User::class,'personal_id', 'id');

    }
}
