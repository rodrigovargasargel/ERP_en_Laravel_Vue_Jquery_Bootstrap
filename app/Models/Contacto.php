<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'contactos';
    public $timestamps = false;

    protected $fillable = ['contacto','tipo_contacto','correo','telefono','rut'];

    public function tipos_contacto(){
        return $this->belongsTo(MantenedorTipoContacto::class, 'tipo_contacto');
    }
}