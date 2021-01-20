<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivoCotizacion extends Model
{
    protected $table = 'archivos_cotizaciones';

    protected $fillable = ['nombre','enviado_por_correo','eliminado','contacto_factibilidades_id'];

    public function contacto_factibilidad()
    {
        return $this->belongsTo(Contacto_Factibilidad::class, 'contacto_factibilidades_id');
    }
}
