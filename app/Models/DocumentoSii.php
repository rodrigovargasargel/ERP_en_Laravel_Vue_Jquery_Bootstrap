<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoSii extends Model
{
    protected $table = "documentos_sii";
    public $timestamps = false;
    
    protected $fillable = ['id','documento','nombre_corto','es_de_compra','enviar_correo','color'];

}
