<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanCambio extends Model
{
    protected $table = 'planes_cambios';
    public $timestamps = false;

    protected $fillable = ['usuarios_id','rut','servicios_id','plan_anterior','plan_anterior_txt','plan_nuevo'];


    public function usuarios() {
        return $this->belongsTo(User::class, 'usuarios_id');
    }

    public function servicios() {
        return $this->belongsTo(Servicio::class, 'servicios_id', 'Id');
    }

    
    
}