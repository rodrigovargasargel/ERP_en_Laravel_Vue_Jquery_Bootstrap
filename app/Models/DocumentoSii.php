<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoSii extends Model
{
    protected $table = "documentos_sii";

    protected $fillable = ['id', 'documento', 'es_de_compra'];

}
