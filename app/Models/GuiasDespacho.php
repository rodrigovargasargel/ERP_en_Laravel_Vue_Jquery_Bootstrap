<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuiasDespacho extends Model
{
    protected $table = 'guias_despacho';
    public $timestamps = true;

    protected $fillable = [ 'nro_guia', 'id_bsale', 'id_guide_bsale', 'fecha', 'rut', 'tipo_guia', 'ticket_ot_id', 
                            'direccion_destino', 'destinatario', 'comuna_destino', 'usuarios_id', 'urlPDF'];

    const GUIA_VENTA                = 1;
    const GUIA_VENTA_EFECTUAR       = 2;
    const GUIA_CONSIGNACION         = 3;
    const GUIA_ENTREGA_GRATIS       = 4;
    const GUIA_TRASLADO             = 5;
    const GUIA_OTRO_TRASLADO        = 6;
    const GUIA_DEVOLUCION           = 7;

    public static function availableTypes()
    {
        try {
            return [
            
                static::GUIA_VENTA              => 'Operación constituye venta',
                static::GUIA_VENTA_EFECTUAR     => 'Ventas por efectuar',
                static::GUIA_CONSIGNACION       => 'Consignaciones',
                static::GUIA_ENTREGA_GRATIS     => 'Entrega gratuita',
                static::GUIA_TRASLADO           => 'Traslados internos',
                static::GUIA_OTRO_TRASLADO      => 'Otros traslados no venta',
                static::GUIA_DEVOLUCION         => 'Guía de devolución',
            ];
        } catch (Exception $e) {
            return '';
        }
        
    }

    public function tipoGuia()
    {
        return static::getTipoGuia($this->tipo_guia);
    }

    public static function getTipoGuia($tipo)
    {
        return @static::availableTypes()[$tipo];
    }

    public function ticket_ot() {
        return $this->belongsTo(TicketOt::class, 'ticket_ot_id', 'id');
    }

    public function guias_detalle() {
        return $this->hasMany(GuiasDetalle::class, 'guias_despacho_id', 'id');
    }

    public function clientes() {
        return $this->belongsTo(Cliente::class, 'rut', 'id');
    }

}
