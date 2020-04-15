<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;

    protected $table = 'planes';
    public $timestamps = true;

    protected $dates = [
        'deleted_at',
    ];

    protected $fillable = ['nombre','velocidad_subida','velocidad_bajada','valor_referencia','tipo_moneda','activo'];

    public function contacto_factibilidades()
    {
        return $this->hasMany(Contacto_Factibilidad::class, 'planes_id', 'id');
    }
}
