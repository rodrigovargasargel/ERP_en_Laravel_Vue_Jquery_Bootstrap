<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Rut', 'Grupo', 'TipoFactura', 'Valor', 'Descuento', 'IdServicio', 'Codigo', 'Descripcion', 'EstatusInstalacion', 'FechaInstalacion', 'InstaladoPor', 'Comentario', 'UsuarioPppoe', 'Conexion', 'IdUsuarioSession', 'Direccion', 'Latitud', 'Longitud', 'Referencia', 'Contacto', 'Fono', 'FechaComprometidaInstalacion', 'PosibleEstacion', 'Equipamiento', 'SenalTeorica','IdUsuarioAsignado','SenalFinal', 'EstacionFinal', 'EstatusFacturacion', 'CostoInstalacion', 'FacturarSinInstalacion', 'CostoInstalacionDescuento', 'UsuarioPppoeTeorico', 'FechaFacturacion', 'FechaInicioDesactivacion', 'FechaFinalDesactivacion', 'FechaUltimoCobro', 'NombreServicioExtra', 'EstatusServicio', 'tipo_moneda', 'create_at', 'update_at', 'CostoInstalacionBackup', 'descuentoTemporal'
    ];

    public function servicios(){
        return $this->belongsTo(GrupoServicio::class, 'Grupo', 'IdGrupo');
    }
    public function tipo_servicios(){
        return $this->belongsTo(TipoServicio::class, 'IdServicio', 'IdServicio');
    }
    public function tipo_facturas(){
        return $this->belongsTo(TipoFactura::class, 'TipoFactura', 'id');
    }
    public function estado_servicios(){
        return $this->belongsTo(EstadoServicio::class, 'EstatusServicio', 'id');
    }
    public function clientes(){
        return $this->belongsTo(Cliente::class, 'Rut', 'rut');
    }
    public function tecnico_asignado(){
        return $this->belongsTo(\App\User::class, 'IdUsuarioAsignado', 'id');
    }
    public function tecnico_instalador(){
        return $this->belongsTo(\App\User::class, 'InstaladoPor', 'id');
    }

    public function arriendo_equipos(){   // 1
        return $this->hasOne(ArriendoEquiposDato::class, 'IdServicio', 'Id');
    }
    public function servicio_internet(){  // 2
        return $this->hasOne(ServicioInternet::class, 'IdServicio', 'Id');
    }
    public function ip_fija(){     // 4
        return $this->hasOne(DireccionIPFija::class, 'IdServicio', 'Id');
    }
    public function puerto_publico(){   // 3
        return $this->hasOne(PuertoPublico::class, 'IdServicio', 'Id');
    }
    public function mantencion_red(){   // 5
        return $this->hasOne(MantencionRed::class, 'IdServicio', 'Id');
    }
    public function trafico_generado(){  // 6
        return $this->hasOne(TraficoGenerado::class, 'IdServicio', 'Id');
    }

}
