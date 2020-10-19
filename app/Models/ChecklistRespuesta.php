<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Parametro;
use DB;

class ChecklistRespuesta extends Model
{
    protected $table = 'checklist_respuestas';

    protected $fillable = ['respuesta_texto','respuesta_numerica','checklists_id','seccion_checklist_has_parametro_id'];

    public function ticket_checklist()
    {
        return $this->belongsTo(TicketChecklist::class, 'checklists_id');
    }

    public function parametro()
    {
        $par = DB::table('seccion_checklist_has_parametro')->where('id',$this->seccion_checklist_has_parametro_id)->first();
        $parametro = Parametro::where('id',$par->parametro_id)->first();
        return $parametro;
    }
}
