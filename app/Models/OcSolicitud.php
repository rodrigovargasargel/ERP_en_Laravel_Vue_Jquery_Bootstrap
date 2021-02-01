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
    const STATUS_OC_PARCIAL     = 6;
    const STATUS_OC_TOTAL       = 7;
    const STATUS_ENVIADA        = 8;

    public static function availableStatus()
    {
        try {
            return [
                static::STATUS_CREADA       => 'Creada',
                static::STATUS_RECHAZADA    => 'Rechazada',
                static::STATUS_APROBADA     => 'Aprobada',
                static::STATUS_OC_PARCIAL   => 'OC Parcial',
                static::STATUS_OC_TOTAL     => 'Con OC',
                static::STATUS_ENVIADA      => 'Enviada',
            ];
        } catch (Exception $e) {
            return '';
        }
        
    }

    public static function availableBadges()
    {
        try {
            return [
                static::STATUS_CREADA       => 'badge badge-warning',
                static::STATUS_RECHAZADA    => 'badge badge-danger',
                static::STATUS_APROBADA     => 'badge badge-success',
                static::STATUS_OC_PARCIAL   => 'badge badge-info',
                static::STATUS_OC_TOTAL     => 'badge badge-info',
                static::STATUS_ENVIADA      => 'badge badge-primary',
            ];
        } catch (Exception $e) {
            return '';
        }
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

    public static function getCantComments($id)
    {
        $eventos = (\DB::select('SELECT COUNT(id) AS comments, (SELECT count(id) FROM oc_auditoria WHERE  oc_solicitud_id = '.$id.') AS eventos FROM oc_comentarios WHERE oc_solicitud_id = '.$id));
        $cant = 0;
        foreach ($eventos as $key => $value) {
            $cant = $value->comments + $value->eventos ;
        }
        return $cant;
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
