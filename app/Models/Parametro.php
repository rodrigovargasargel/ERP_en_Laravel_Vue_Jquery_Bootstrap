<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametro extends Model
{
    protected $table = 'parametro';
    
    protected $fillable = ['nombre','tipo'];

    public function getTipoAttribute($value){
        if($value == 0){
            return 'texto';
        }else if($value == 1){
            return 'numero';
        }else if($value == 2){
            return 'radio';
        }else if($value == 3){
            return 'select';
        }else if($value == 4){
            return 'archivo';
        }
    }
}
