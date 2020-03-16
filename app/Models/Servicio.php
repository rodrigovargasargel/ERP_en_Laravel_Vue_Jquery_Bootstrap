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

}
