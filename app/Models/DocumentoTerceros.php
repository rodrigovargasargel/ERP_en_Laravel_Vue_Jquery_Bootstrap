<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoTerceros extends Model
{
    use SoftDeletes;
    protected $table = 'documento_terceros';

    protected $fillable = ['id_bsale','tipo_documento','nro_documento','fecha_emision','recepcion_sii','rut','client_code','client_activity','year','mes','monto_neto','monto_iva','monto_total','considerar','sii_status','urlPDF'];

}