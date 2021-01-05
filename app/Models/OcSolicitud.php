<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcSolicitud extends Model
{
    protected $table = 'oc_solicitud';
    public $timestamps = false;

    protected $fillable = ['fecha_solicitud', 'usuarios_crea', 'mantenedor_proveedores_id', 'usuarios_aprueba', 'estado_solicitud', 'fecha_aprobacion', 'observaciones'];

    const STATUS_CREADA         = 1;
    const STATUS_RECHAZADA      = 3;
    const STATUS_APROBADA       = 5;
    const STATUS_ENVIADA        = 7;

    public static function availableStatus()
    {
        return [
            static::STATUS_CREADA       => 'Creada',
            static::STATUS_RECHAZADA    => 'Rechazada',
            static::STATUS_APROBADA     => 'Aprobada',
            static::STATUS_ENVIADA      => 'Enviada',
        ];
    }

    public static function availableBadges()
    {
        return [
            static::STATUS_CREADA       => 'badge badge-warning',
            static::STATUS_RECHAZADA    => 'badge badge-danger',
            static::STATUS_APROBADA     => 'badge badge-success',
            static::STATUS_ENVIADA      => 'badge badge-primary',
        ];
    }

    public function statusName()
    {
        return static::getStatusText($this->estado_solicitud);
    }

    public static function getStatusText($status)
    {
        return @static::availableStatus()[$status];
    }

    public function badgesName()
    {
        return static::getBadgesText($this->estado_solicitud);
    }

    public static function getBadgesText($status)
    {
        return @static::availableBadges()[$status];
    }

    public function oc_solicitud_detalle() {
        return $this->hasMany(OcSolicitudDetalle::class, 'oc_solicitud_id', 'id');
    }

    public function proveedores() {
        return $this->belongsTo(\App\mantenedor_proveedor::class, 'mantenedor_proveedores_id', 'id');
    }

    public function usuario_creador() {
        return $this->belongsTo(\App\User::class, 'usuarios_crea', 'id');
    }

    public function usuario_aprobador() {
        return $this->belongsTo(\App\User::class, 'usuarios_aprueba', 'id');
    }
}
