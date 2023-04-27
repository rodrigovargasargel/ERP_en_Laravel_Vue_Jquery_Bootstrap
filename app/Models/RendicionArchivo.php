<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendicionArchivo extends Model
{
    protected $table = 'rendicion_archivos';
    public $timestamps = false;

    protected $fillable = ['rendiciones_id', 'archivo', 'created_at'];


    public function rendiciones() {
        return $this->belongsTo(Rendicion::class, 'rendiciones_id', 'id');
    }


}