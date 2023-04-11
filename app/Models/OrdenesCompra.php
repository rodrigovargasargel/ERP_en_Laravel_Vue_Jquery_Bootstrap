<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;

class OrdenesCompra extends Model
{
    protected $table = 'ordenes_compras';
    use SoftDeletes;
    public $timestamps = false;
    protected $dates = ['deleted_at'];

    protected $fillable = ['empresa', 'fecha_oc', 'usuarios_crea', 'mantenedor_proveedores_id', 
            'mantenedor_bodegas_id', 'oc_condiciones_id', 'estado_oc', 'url_oc', 'observaciones', 
            'neto', 'descuento', 'iva', 'total','aprobacion1','fecha_aprobacion1',
            'aprobacion2','fecha_aprobacion2','pagada', 'proyectos_id'];

    const STATUS_PROCESO        =   0;
    const STATUS_CREADA         =   1;
    const STATUS_RECHAZADA      =   2;
    const STATUS_APROBADA       =   3;
    const STATUS_RECHAZO1       =   4;
    const STATUS_APROBADA1      =   5;
    const STATUS_RECHAZO2       =   6;
    const STATUS_APROBADA2      =   7;
    const STATUS_ENVIADA        =   8;
    const STATUS_BACKORDER        =  -1;

    public static function availableStatus()
    {
        try {
            return [
                static::STATUS_PROCESO      => 'En Proceso',
                static::STATUS_CREADA       => 'Creada',
                static::STATUS_RECHAZADA    => 'Rechazada',
                static::STATUS_APROBADA     => 'Aprobada',
                static::STATUS_RECHAZO1     => 'Rechazada Finanzas',
                static::STATUS_APROBADA1    => 'Aprobada Finanzas',
                static::STATUS_RECHAZO2     => 'Rechazada Gerencia',
                static::STATUS_APROBADA2    => 'Aprobada Gerencia',
                static::STATUS_ENVIADA      => 'Enviada',
                static::STATUS_BACKORDER      => 'Backorder',
            ];
        } catch (Exception $e) {
            return '';
        }
        
    }

    public static function availableBadges()
    {
        try {
            return [
                static::STATUS_PROCESO      => 'badge badge-dark',
                static::STATUS_CREADA       => 'badge badge-warning',
                static::STATUS_RECHAZADA    => 'badge badge-danger',
                static::STATUS_APROBADA     => 'badge badge-success',
                static::STATUS_RECHAZO1     => 'badge badge-danger',
                static::STATUS_APROBADA1    => 'badge badge-info',
                static::STATUS_RECHAZO2     => 'badge badge-danger',
                static::STATUS_APROBADA2    => 'badge badge-success',
                static::STATUS_ENVIADA      => 'badge badge-primary',
                static::STATUS_BACKORDER      => 'fa fa-check',
            ];
        } catch (Exception $e) {
            return '';
        }
    }

    public function statusName()
    {
        if ($this->estado_oc == static::STATUS_APROBADA2) {
            $usuario = User::find($this->aprobacion2);
            if (isset($usuario->id) && ($usuario->nivel_oc == 3)) {
                return "Aprobado Gerencia pp";
            } else {
                return static::getStatusText($this->estado_oc);
            }
        } else {
            return static::getStatusText($this->estado_oc);
        }
    }

    public static function getStatusText($status)
    {
        return @static::availableStatus()[$status];
    }

    public function badgesName()
    {
        return static::getBadgesText($this->estado_oc);
    }

    public static function getBadgesText($status)
    {
        return @static::availableBadges()[$status];
    }

    public static function getCantComments($id)
    {
        $eventos = (\DB::select('SELECT COUNT(id) AS comments, (SELECT count(id) FROM oc_auditoria WHERE  ordenes_compras_id = '.$id.') AS eventos FROM oc_comentarios WHERE ordenes_compras_id = '.$id));
        $cant = 0;
        foreach ($eventos as $key => $value) {
            $cant = $value->comments + $value->eventos ;
        }
        return $cant;
    }

    public function oc_detalle() {
        return $this->hasMany(OcDetalle::class, 'ordenes_compras_id', 'id');
    }

    public function proveedores() {
        return $this->belongsTo(\App\mantenedor_proveedor::class, 'mantenedor_proveedores_id', 'id');
    }
    public function bodegas(){
        return $this->belongsTo(\App\mantenedor_bodega::class, 'mantenedor_bodegas_id');
    }

    public function usuario_creador() {
        return $this->belongsTo(\App\User::class, 'usuarios_crea', 'id');
    }

    public function condiciones() {
        return $this->belongsTo(OcCondicion::class, 'oc_condiciones_id', 'id');
    }

    public function usuario_aprueba1() {
        return $this->belongsTo(\App\User::class, 'aprobacion1', 'id');
    }

    public function usuario_aprueba2() {
        return $this->belongsTo(\App\User::class, 'aprobacion2', 'id');
    }

    public function proyectos() {
        return $this->belongsTo(Proyecto::class, 'proyectos_id', 'id');
    }

}
