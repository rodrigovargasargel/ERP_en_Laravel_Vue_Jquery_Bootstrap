<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'personaempresa';
    public $timestamps = false;

    protected $fillable = [
        'rut', 'dv', 'nombre', 'giro', 'direccion', 'correo', 'contacto', 'comentario', 'telefono', 'region', 'ciudad', 'alias', 'tipo_cliente', 'id_usuario_sistema', 'clase_cliente', 'cliente_id_bsale', 'tipo_pago_bsale_id', 'posee_pac', 'state', 'fecha_creacion', 'fecha_actualizacion', 'href', 'firstName', 'lastName', 'hasCredit', 'maxCredit', 'city', 'companyOrPerson', 'accumulatePoints', 'points', 'pointsUpdated', 'sendDte', 'isForeigner', 'posee_prefactura'
    ];

}
